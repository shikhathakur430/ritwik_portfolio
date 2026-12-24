<?php
/**
 * Idempotent Initial Content Seeder
 * Seeds tables ONLY when empty, reading exact verbatim content from the existing
 * public HTML files so zero copy, FAQs, images, or layout details are altered.
 */

function cmsResolveBlogCategorySlug(string $slug): string
{
    if (strpos($slug, 'video-editing') !== false || strpos($slug, 'reels-vs-long-form') !== false) {
        return 'video-marketing';
    }
    if (strpos($slug, 'social-media') !== false || strpos($slug, '-smo-') !== false || strpos($slug, 'smo-') !== false) {
        return 'social-media-marketing';
    }
    if (strpos($slug, '-seo-') !== false || strpos($slug, 'seo-') !== false) {
        return 'seo';
    }
    if (strpos($slug, 'ppc') !== false || strpos($slug, 'google-ads') !== false || strpos($slug, 'performance-marketing') !== false) {
        return 'paid-ads-ppc';
    }
    if (strpos($slug, 'branding') !== false || strpos($slug, 'brand-identity') !== false) {
        return 'branding-design';
    }
    if (strpos($slug, 'ecommerce') !== false || strpos($slug, 'product-photography') !== false || strpos($slug, 'product-shoot') !== false) {
        return 'e-commerce';
    }
    return 'seo';
}

function cmsExtractFaqsAndCleanHtml(string $faqListInnerHtml): array
{
    $faqs = [];
    if (preg_match_all('/<div class="faq-item[^"]*">.*?<span class="faq-question">(.*?)<\/span>.*?<div class="faq-panel-inner">\s*(.*?)\s*<\/div>\s*<\/div>\s*<\/div>/s', $faqListInnerHtml, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $m) {
            $q = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
            $inner = trim($m[2]);
            $a = '';
            if (preg_match('/^<p>(.*)<\/p>$/s', $inner, $pm)) {
                $a = trim(html_entity_decode(strip_tags($pm[1]), ENT_QUOTES, 'UTF-8'));
            } elseif ($inner !== '') {
                $a = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES, 'UTF-8'));
            }
            $faqs[] = ['q' => $q, 'a' => $a];
        }
    }
    return $faqs;
}

function ensureInitialCmsData(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }

    $rootDir = dirname(__DIR__);

    // 1. Seed blog_categories if empty
    $catCount = (int) $pdo->query('SELECT COUNT(*) FROM `blog_categories`')->fetchColumn();
    if ($catCount === 0) {
        $categories = [
            ['Video Marketing', 'video-marketing', 'Reels, short-form editing, retention pacing, and video production strategy.'],
            ['Social Media Marketing', 'social-media-marketing', 'Organic & paid social strategy, SMO, and platform growth across Delhi.'],
            ['SEO', 'seo', 'Technical audits, local SEO, search intent, and organic traffic strategy.'],
            ['Paid Ads & PPC', 'paid-ads-ppc', 'Google Ads, Meta Ads, ROAS tracking, and performance marketing.'],
            ['Branding & Design', 'branding-design', 'Brand identity systems, packaging, and graphic design strategy.'],
            ['E-Commerce', 'e-commerce', 'Product photography, marketplace operations, and conversion optimization.'],
        ];
        $stmt = $pdo->prepare('INSERT INTO `blog_categories` (`name`, `slug`, `description`) VALUES (?, ?, ?)');
        foreach ($categories as $cat) {
            $stmt->execute($cat);
        }
    }

    $catMap = [];
    foreach ($pdo->query('SELECT id, slug FROM `blog_categories`')->fetchAll() as $row) {
        $catMap[$row['slug']] = (int) $row['id'];
    }

    // 2. Seed all 27 existing blogs verbatim when blogs table is empty
    $blogCount = (int) $pdo->query('SELECT COUNT(*) FROM `blogs`')->fetchColumn();
    if ($blogCount === 0 && is_file($rootDir . '/blogs.html')) {
        $blogsHtml = file_get_contents($rootDir . '/blogs.html');
        if ($blogsHtml !== false && preg_match_all(
            '/<article class="project-card blog-card reveal">.*?<img src="([^"]+)"\s+alt="([^"]*)">.*?<h2>\s*<a href="([^"]+)">(.*?)<\/a>\s*<\/h2>\s*<p>(.*?)<\/p>/s',
            $blogsHtml,
            $cards,
            PREG_SET_ORDER
        )) {
            $insertBlog = $pdo->prepare(
                'INSERT INTO `blogs`
                 (`title`, `slug`, `category_id`, `featured_image`, `image_alt`, `short_description`, `content_html`, `faq_heading`, `faqs_json`, `after_faq_html`, `seo_title`, `meta_description`, `status`, `publish_date`, `publish_time`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );

            $baseDate = new DateTimeImmutable('2026-10-01');
            foreach ($cards as $idx => $card) {
                $featuredImage = trim($card[1]);
                $imageAlt = html_entity_decode(trim($card[2]), ENT_QUOTES, 'UTF-8');
                $hrefFile = trim($card[3]);
                $slug = preg_replace('/\.(html|php)$/i', '', $hrefFile);
                $title = html_entity_decode(trim($card[4]), ENT_QUOTES, 'UTF-8');
                $shortDesc = html_entity_decode(trim(strip_tags($card[5])), ENT_QUOTES, 'UTF-8');

                $sourcePath = $rootDir . '/' . preg_replace('/\.php$/i', '.html', $hrefFile);
                $seoTitle = $title . ' | Ritwik Sachdeva';
                $metaDesc = $shortDesc;
                $contentHtml = '<p>' . htmlspecialchars($shortDesc, ENT_QUOTES, 'UTF-8') . '</p>';
                $faqHeading = 'FAQs';
                $faqs = [];
                $afterFaqHtml = '';

                if (is_file($sourcePath)) {
                    $artRaw = file_get_contents($sourcePath);
                    if ($artRaw !== false) {
                        if (preg_match('/<title>(.*?)<\/title>/s', $artRaw, $tm)) {
                            $seoTitle = html_entity_decode(trim($tm[1]), ENT_QUOTES, 'UTF-8');
                        }
                        if (preg_match('/<meta\s+name="description"\s+content="([^"]*)"/s', $artRaw, $dm)) {
                            $metaDesc = html_entity_decode(trim($dm[1]), ENT_QUOTES, 'UTF-8');
                        }
                        if (preg_match('/<article class="blog-article-card[^"]*">(.*?)<\/article>/s', $artRaw, $am)) {
                            $inner = trim($am[1]);
                            // Remove leading <h1>...</h1> (rendered from title field)
                            $inner = preg_replace('/^<h1[^>]*>.*?<\/h1>\s*/s', '', $inner, 1);
                            // Normalize any internal .html links inside content to .php
                            $inner = preg_replace('/href="([a-z0-9-]+)\.html((?:[#?][^"]*)?)"/', 'href="$1.php$2"', $inner);

                            $faqPos = strpos($inner, '<div class="faq-list">');
                            if ($faqPos !== false) {
                                $beforeList = substr($inner, 0, $faqPos);
                                if (preg_match('/^(.*)(<h2>(.*?)<\/h2>\s*)$/s', $beforeList, $hm)) {
                                    $contentHtml = trim($hm[1]);
                                    $faqHeading = trim(html_entity_decode(strip_tags($hm[3]), ENT_QUOTES, 'UTF-8'));
                                } else {
                                    $contentHtml = trim($beforeList);
                                }

                                // Find matching closing </div> of <div class="faq-list">
                                $offset = $faqPos + strlen('<div class="faq-list">');
                                $depth = 1;
                                $len = strlen($inner);
                                $endPos = $len;
                                while ($depth > 0 && $offset < $len) {
                                    $nextOpen = strpos($inner, '<div', $offset);
                                    $nextClose = strpos($inner, '</div>', $offset);
                                    if ($nextClose === false) {
                                        break;
                                    }
                                    if ($nextOpen !== false && $nextOpen < $nextClose) {
                                        $depth++;
                                        $offset = $nextOpen + 4;
                                    } else {
                                        $depth--;
                                        $offset = $nextClose + 6;
                                        if ($depth === 0) {
                                            $endPos = $offset;
                                        }
                                    }
                                }
                                $faqListInner = substr($inner, $faqPos + strlen('<div class="faq-list">'), ($endPos - 6) - ($faqPos + strlen('<div class="faq-list">')));
                                $faqs = cmsExtractFaqsAndCleanHtml($faqListInner);
                                $afterFaqHtml = trim(substr($inner, $endPos));
                            } else {
                                $contentHtml = $inner;
                            }
                        }
                    }
                }

                $catSlug = cmsResolveBlogCategorySlug($slug);
                $catId = $catMap[$catSlug] ?? (reset($catMap) ?: null);
                $pubDate = $baseDate->modify('+' . ($idx * 2) . ' days')->format('Y-m-d');

                $insertBlog->execute([
                    $title,
                    $slug,
                    $catId,
                    $featuredImage,
                    $imageAlt,
                    $shortDesc,
                    $contentHtml,
                    $faqHeading,
                    json_encode($faqs, JSON_UNESCAPED_UNICODE),
                    $afterFaqHtml !== '' ? $afterFaqHtml : null,
                    $seoTitle,
                    $metaDesc,
                    'Published',
                    $pubDate,
                    '10:00:00',
                ]);
            }
        }
    }

    // 3. Seed both existing case studies verbatim when case_studies table is empty
    $csCount = (int) $pdo->query('SELECT COUNT(*) FROM `case_studies`')->fetchColumn();
    if ($csCount === 0) {
        $csSources = [
            [
                'file'       => $rootDir . '/meta-ads-case-study-for-education.html',
                'slug'       => 'meta-ads-case-study-for-education',
                'industry'   => 'Education & Coaching',
                'service'    => 'Meta Ads (Facebook & Instagram Advertising)',
                'keyResults' => '338 Messaging Conversations • ₹12.26 / Conversation • ₹4,144.39 Spend',
                'image'      => 'https://ritwiksachdeva.in/wp-content/uploads/2026/09/meta-ads-performance-dashboard-338-messaging-conversations.png.webp',
                'alt'        => 'Meta Ads Performance Dashboard - 338 Messaging Conversations',
                'pubDate'    => '2026-11-15',
            ],
            [
                'file'       => $rootDir . '/digital-marketing-case-study-for-ngo.html',
                'slug'       => 'digital-marketing-case-study-for-ngo',
                'industry'   => 'NGO / Non-Profit Organization',
                'service'    => 'Meta Ads (Facebook & Instagram Advertising)',
                'keyResults' => '88,520 Total Reach • ₹1.94 Cost Per Result • ₹171.58 Ad Spend',
                'image'      => 'https://ritwiksachdeva.in/wp-content/uploads/2026/09/ngo-digital-marketing-challenges.webp',
                'alt'        => 'A woman working on a laptop with sticky notes about NGO marketing budgets and low audience awareness challenges',
                'pubDate'    => '2026-11-28',
            ],
        ];

        $insertCs = $pdo->prepare(
            'INSERT INTO `case_studies`
             (`title`, `slug`, `industry`, `service`, `key_results`, `meta_badge`, `featured_image`, `image_alt`, `top_action_text`, `top_action_url`, `lead_intro_html`, `overview_html`, `challenge_html`, `approach_html`, `implemented_html`, `results_html`, `takeaways_html`, `faqs_json`, `cta_heading`, `cta_text`, `cta_btn_text`, `cta_btn_url`, `seo_title`, `meta_description`, `status`, `publish_date`, `publish_time`)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($csSources as $csMeta) {
            if (!is_file($csMeta['file'])) {
                continue;
            }
            $raw = file_get_contents($csMeta['file']);
            if ($raw === false) {
                continue;
            }

            $title = $csMeta['slug'];
            if (preg_match('/<h1[^>]*>(.*?)<\/h1>/s', $raw, $m)) {
                $title = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
            }
            $seoTitle = preg_match('/<title>(.*?)<\/title>/s', $raw, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : $title;
            $metaDesc = preg_match('/<meta\s+name="description"\s+content="([^"]*)"/s', $raw, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : '';

            $cardHtml = '';
            if (preg_match('/<section class="case-study-card[^"]*">(.*?)<\/section>/s', $raw, $cm)) {
                $cardHtml = trim($cm[1]);
            }

            $metaBadge = preg_match('/<span class="case-study-meta">(.*?)<\/span>/s', $cardHtml, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : '';
            $topActionText = '';
            $topActionUrl = '';
            if (preg_match('/<div class="case-study-top-action">\s*<a href="([^"]+)"[^>]*>(.*?)<\/a>\s*<\/div>/s', $cardHtml, $m)) {
                $topActionUrl = trim($m[1]);
                $topActionText = html_entity_decode(trim($m[2]), ENT_QUOTES, 'UTF-8');
            }

            // Slice between </h1> and <h2>Project Overview</h2> for exact lead intro (figures/metrics/paragraph)
            $leadIntro = '';
            if (preg_match('/<\/h1>(.*?)<h2>Project Overview<\/h2>/s', $cardHtml, $m)) {
                $lead = trim($m[1]);
                $lead = preg_replace('/<div class="case-study-top-action">.*?<\/div>\s*/s', '', $lead, 1);
                $leadIntro = trim($lead);
            }

            $extractBetween = static function (string $startTag, string $endPattern) use ($cardHtml): string {
                if (preg_match('/' . preg_quote($startTag, '/') . '(.*?)' . $endPattern . '/s', $cardHtml, $m)) {
                    return trim($m[1]);
                }
                return '';
            };

            $overviewHtml    = $extractBetween('<h2>Project Overview</h2>', '<h2>The Challenge<\/h2>');
            $challengeHtml   = $extractBetween('<h2>The Challenge</h2>', '<h2>Our Approach<\/h2>');
            $approachHtml    = $extractBetween('<h2>Our Approach</h2>', '<h2>What We Implemented<\/h2>');
            $implementedHtml = $extractBetween('<h2>What We Implemented</h2>', '<h2>Results<\/h2>');
            $resultsHtml     = $extractBetween('<h2>Results</h2>', '<h2>Key Takeaways<\/h2>');
            $takeawaysHtml   = $extractBetween('<h2>Key Takeaways</h2>', '<h2>Frequently Asked Questions<\/h2>');

            $faqs = [];
            if (preg_match('/<h2>Frequently Asked Questions<\/h2>\s*<div class="faq-list">(.*?)<\/div>\s*<h2>/s', $cardHtml, $fm)) {
                // Find exact matching closing </div> of faq-list
                $pos = strpos($cardHtml, '<div class="faq-list">');
                if ($pos !== false) {
                    $off = $pos + strlen('<div class="faq-list">');
                    $depth = 1;
                    $end = strlen($cardHtml);
                    while ($depth > 0 && $off < strlen($cardHtml)) {
                        $no = strpos($cardHtml, '<div', $off);
                        $nc = strpos($cardHtml, '</div>', $off);
                        if ($nc === false) {
                            break;
                        }
                        if ($no !== false && $no < $nc) {
                            $depth++;
                            $off = $no + 4;
                        } else {
                            $depth--;
                            $off = $nc + 6;
                            if ($depth === 0) {
                                $end = $off;
                            }
                        }
                    }
                    $faqInner = substr($cardHtml, $pos + strlen('<div class="faq-list">'), ($end - 6) - ($pos + strlen('<div class="faq-list">')));
                    $faqs = cmsExtractFaqsAndCleanHtml($faqInner);
                    $tail = substr($cardHtml, $end);
                } else {
                    $tail = '';
                }
            } else {
                $tail = '';
            }

            $ctaHeading = preg_match('/<h2>(.*?)<\/h2>/s', $tail, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : '';
            $ctaText = preg_match('/<p>(.*?)<\/p>/s', $tail, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : '';
            $ctaBtnText = 'Contact Us';
            $ctaBtnUrl = 'https://ritwiksachdeva.in/contact-us/';
            if (preg_match('/<a href="([^"]+)"[^>]*>(.*?)<\/a>/s', $tail, $m)) {
                $ctaBtnUrl = trim($m[1]);
                $ctaBtnText = html_entity_decode(trim($m[2]), ENT_QUOTES, 'UTF-8');
            }

            $insertCs->execute([
                $title,
                $csMeta['slug'],
                $csMeta['industry'],
                $csMeta['service'],
                $csMeta['keyResults'],
                $metaBadge !== '' ? $metaBadge : null,
                $csMeta['image'],
                $csMeta['alt'],
                $topActionText !== '' ? $topActionText : null,
                $topActionUrl !== '' ? $topActionUrl : null,
                $leadIntro,
                $overviewHtml,
                $challengeHtml,
                $approachHtml,
                $implementedHtml,
                $resultsHtml,
                $takeawaysHtml,
                json_encode($faqs, JSON_UNESCAPED_UNICODE),
                $ctaHeading,
                $ctaText,
                $ctaBtnText,
                $ctaBtnUrl,
                $seoTitle,
                $metaDesc,
                'Published',
                $csMeta['pubDate'],
                '10:00:00',
            ]);
        }
    }

    // 4. Seed existing assets/images into media_files when empty
    $mediaCount = (int) $pdo->query('SELECT COUNT(*) FROM `media_files`')->fetchColumn();
    if ($mediaCount === 0 && is_dir($rootDir . '/assets/images')) {
        $stmtMedia = $pdo->prepare(
            'INSERT INTO `media_files` (`filename`, `original_name`, `file_path`, `mime_type`, `file_ext`, `file_size_bytes`, `width`, `height`, `alt_text`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $files = glob($rootDir . '/assets/images/*.{jpg,jpeg,png,webp,gif,svg}', GLOB_BRACE) ?: [];
        sort($files);
        foreach ($files as $filePath) {
            $name = basename($filePath);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $mimeMap = [
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'webp' => 'image/webp',
                'gif'  => 'image/gif',
                'svg'  => 'image/svg+xml',
            ];
            $size = (int) filesize($filePath);
            $w = null;
            $h = null;
            if ($ext !== 'svg') {
                $info = @getimagesize($filePath);
                if (is_array($info)) {
                    $w = (int) $info[0];
                    $h = (int) $info[1];
                }
            }
            $alt = ucwords(str_replace(['-', '_'], ' ', pathinfo($name, PATHINFO_FILENAME)));
            $stmtMedia->execute([
                $name,
                $name,
                'assets/images/' . $name,
                $mimeMap[$ext] ?? 'application/octet-stream',
                strtoupper($ext),
                $size,
                $w,
                $h,
                $alt,
            ]);
        }
    }

    // 5. Seed initial internal links if empty
    $linkCount = (int) $pdo->query('SELECT COUNT(*) FROM `internal_links`')->fetchColumn();
    if ($linkCount === 0) {
        $links = [
            ['Blog', 'common-video-editing-mistakes-that-reduce-engagement.php', 'Service Page', 'video-editing-services-in-delhi.php', 'video editing services in Delhi', 'Active'],
            ['Blog', 'common-seo-myths-delhi-business-owners-still-believe.php', 'Service Page', 'seo-expert-in-delhi.php', 'SEO expert in Delhi', 'Active'],
            ['Blog', 'google-ads-vs-meta-ads-which-works-better-for-delhi-businesses.php', 'Service Page', 'ppc-expert-in-delhi.php', 'PPC management consultation', 'Active'],
            ['Case Study', 'meta-ads-case-study-for-education.php', 'Service Page', 'social-media-strategy.php', 'Meta Ads management in Delhi', 'Active'],
            ['Homepage', 'index.php', 'Case Study', 'case-studies.php', 'View Case Studies', 'Active'],
        ];
        $stmtLink = $pdo->prepare('INSERT INTO `internal_links` (`source_type`, `source_page`, `target_type`, `target_page`, `anchor_text`, `status`) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($links as $lnk) {
            $stmtLink->execute($lnk);
        }
    }

    // 6. Seed site_settings if empty
    $setCount = (int) $pdo->query('SELECT COUNT(*) FROM `site_settings`')->fetchColumn();
    if ($setCount === 0) {
        $defaults = [
            'site_title'     => 'Ritwik Sachdeva',
            'tagline'        => 'Digital Marketing Consultant in Delhi',
            'contact_email'  => 'Info@ritwiksachdeva.in',
            'phone'          => '9289626986',
            'location'       => 'Delhi, India',
            'seo_separator'  => '|',
            'instagram_url'  => 'https://www.instagram.com/ritwik_sachdeva_official/',
            'linkedin_url'   => 'https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/',
            'facebook_url'   => 'https://www.facebook.com/profile.php?id=61571461323750',
        ];
        $stmtSet = $pdo->prepare('INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES (?, ?)');
        foreach ($defaults as $k => $v) {
            $stmtSet->execute([$k, $v]);
        }
    }

    $seeded = true;
}
