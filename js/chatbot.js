/**
 * RITWIK SACHDEVA PORTFOLIO - CUTE CODING CAT CHATBOT STICKER
 * Renders a hand-drawn cartoon coding cat sticker in the bottom-left corner
 * (separate from the existing vertical floating dock) and an interactive themed chat window.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    injectChatbotUI();
    initChatbotBehavior();
  });

  function injectChatbotUI() {
    if (document.getElementById('cat-chatbot-launcher')) return;

    const launcher = document.createElement('button');
    launcher.id = 'cat-chatbot-launcher';
    launcher.type = 'button';
    launcher.className = 'cat-sticker-btn';
    launcher.setAttribute('aria-label', 'Open Coding Cat Assistant — Hey! Need help?');
    launcher.setAttribute('aria-expanded', 'false');
    launcher.setAttribute('aria-controls', 'cat-chat-window');
    launcher.setAttribute('data-tooltip', 'Hey! Need help?');

    // Hand-drawn die-cut sticker SVG: chocolate & cream coding cat with round glasses & tiny laptop
    launcher.innerHTML = `
      <svg class="cat-sticker-svg" viewBox="0 0 130 130" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Sticker white outline halo -->
        <g stroke="#FFF9F3" stroke-width="9" stroke-linejoin="round" stroke-linecap="round">
          <path d="M35 50 L29 22 L52 36 C59 33 71 33 78 36 L101 22 L95 50 C102 58 104 70 100 81 C106 85 110 93 108 102 L22 102 C20 93 24 85 30 81 C26 70 28 58 35 50 Z"/>
          <rect x="26" y="84" width="78" height="32" rx="7"/>
        </g>

        <!-- Cat tail peek -->
        <path class="cat-tail" d="M98 95 C112 92 117 79 110 71" stroke="#5B342D" stroke-width="7" stroke-linecap="round"/>
        <path class="cat-tail" d="M98 95 C112 92 117 79 110 71" stroke="#FFF0E6" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="1 18"/>

        <!-- Cat body (cream & chocolate) -->
        <ellipse cx="65" cy="92" rx="34" ry="22" fill="#FFF0E6" stroke="#5B342D" stroke-width="2.8"/>

        <!-- Ears -->
        <path d="M35 53 L29 22 L54 37 Z" fill="#5B342D" stroke="#5B342D" stroke-width="2.8" stroke-linejoin="round"/>
        <path d="M95 53 L101 22 L76 37 Z" fill="#5B342D" stroke="#5B342D" stroke-width="2.8" stroke-linejoin="round"/>
        <!-- Pastel pink inner ears -->
        <path d="M36 47 L33 29 L49 38 Z" fill="#F4C9CE"/>
        <path d="M94 47 L97 29 L81 38 Z" fill="#F4C9CE"/>

        <!-- Head -->
        <ellipse cx="65" cy="59" rx="35" ry="29" fill="#FFF9F3" stroke="#5B342D" stroke-width="2.8"/>
        <!-- Chocolate fur forehead patch -->
        <path d="M48 33 C58 29 72 29 82 33 C77 42 71 45 65 43 C59 45 53 42 48 33 Z" fill="#5B342D"/>
        <!-- Cute chocolate cheek fur tufts -->
        <path d="M31 60 C27 62 27 65 32 66" stroke="#5B342D" stroke-width="2.4" stroke-linecap="round"/>
        <path d="M99 60 C103 62 103 65 98 66" stroke="#5B342D" stroke-width="2.4" stroke-linecap="round"/>

        <!-- Rosy pastel pink cheeks -->
        <ellipse cx="43" cy="67" rx="5.5" ry="3.5" fill="#F4C9CE"/>
        <ellipse cx="87" cy="67" rx="5.5" ry="3.5" fill="#F4C9CE"/>

        <!-- Expressive blinking eyes -->
        <g class="cat-eyes">
          <circle cx="51" cy="57" r="4.6" fill="#292626"/>
          <circle cx="79" cy="57" r="4.6" fill="#292626"/>
          <circle cx="52.6" cy="55.3" r="1.6" fill="#FFFFFF"/>
          <circle cx="80.6" cy="55.3" r="1.6" fill="#FFFFFF"/>
        </g>

        <!-- Small round glasses -->
        <circle cx="51" cy="57" r="9.5" fill="rgba(255,255,255,0.22)" stroke="#5B342D" stroke-width="2.4"/>
        <circle cx="79" cy="57" r="9.5" fill="rgba(255,255,255,0.22)" stroke="#5B342D" stroke-width="2.4"/>
        <path d="M60.5 57 C63 55 67 55 69.5 57" stroke="#5B342D" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M41.5 56 L32 54" stroke="#5B342D" stroke-width="2" stroke-linecap="round"/>
        <path d="M88.5 56 L98 54" stroke="#5B342D" stroke-width="2" stroke-linecap="round"/>

        <!-- Cute pink nose & friendly smile -->
        <path d="M62.5 64 L67.5 64 L65 67 Z" fill="#F4C9CE" stroke="#5B342D" stroke-width="1.6" stroke-linejoin="round"/>
        <path d="M59 69 C61 72 64 72 65 68.5 C66 72 69 72 71 69" stroke="#5B342D" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>

        <!-- Whiskers -->
        <path d="M35 62 L23 60 M35 67 L22 69" stroke="#5B342D" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M95 62 L107 60 M95 67 L108 69" stroke="#5B342D" stroke-width="1.8" stroke-linecap="round"/>

        <!-- Tiny animated laptop -->
        <g class="cat-laptop">
          <rect x="33" y="84" width="64" height="33" rx="6" fill="#5B342D" stroke="#292626" stroke-width="2"/>
          <rect x="37" y="88" width="56" height="23" rx="3.5" fill="#F4C9CE"/>
          <!-- Tiny code brackets on screen -->
          <path d="M55 96 L50 99.5 L55 103 M75 96 L80 99.5 L75 103 M67 94.5 L63 104.5" stroke="#5B342D" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
          <!-- Laptop base -->
          <rect x="27" y="114" width="76" height="6" rx="3" fill="#FFF0E6" stroke="#5B342D" stroke-width="2"/>
        </g>

        <!-- Tiny paws typing -->
        <ellipse cx="42" cy="87" rx="6.5" ry="4.5" fill="#FFF9F3" stroke="#5B342D" stroke-width="2.2"/>
        <ellipse cx="88" cy="87" rx="6.5" ry="4.5" fill="#FFF9F3" stroke="#5B342D" stroke-width="2.2"/>

        <!-- Tiny sparkle beside sticker -->
        <path d="M111 33 L113 38 L118 40 L113 42 L111 47 L109 42 L104 40 L109 38 Z" fill="#F4C9CE" stroke="#5B342D" stroke-width="1.4"/>
      </svg>
    `;

    const chatWindow = document.createElement('section');
    chatWindow.id = 'cat-chat-window';
    chatWindow.className = 'cat-chat-window';
    chatWindow.setAttribute('role', 'dialog');
    chatWindow.setAttribute('aria-label', 'Coding Cat Portfolio Assistant');
    chatWindow.setAttribute('aria-hidden', 'true');

    chatWindow.innerHTML = `
      <header class="cat-chat-header">
        <div class="cat-chat-title-wrap">
          <span class="cat-chat-avatar" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 64 64" fill="none">
              <path d="M14 26 L11 10 L24 18 C29 16 35 16 40 18 L53 10 L50 26 C53 31 54 37 51 42 C46 48 39 51 32 51 C25 51 18 48 13 42 C10 37 11 31 14 26 Z" fill="#FFF9F3" stroke="#5B342D" stroke-width="3"/>
              <circle cx="24" cy="32" r="5" stroke="#5B342D" stroke-width="2.5"/>
              <circle cx="40" cy="32" r="5" stroke="#5B342D" stroke-width="2.5"/>
              <circle cx="24" cy="32" r="2" fill="#292626"/>
              <circle cx="40" cy="32" r="2" fill="#292626"/>
              <path d="M29 39 C30.5 41 33.5 41 35 39" stroke="#5B342D" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
          </span>
          <div>
            <div class="cat-chat-title">CodeKitty Assistant</div>
            <div class="cat-chat-status">Helping you explore Ritwik&rsquo;s work</div>
          </div>
        </div>
        <button type="button" id="cat-chat-close" class="cat-chat-close" aria-label="Close chat window">&times;</button>
      </header>

      <div id="cat-chat-messages" class="cat-chat-messages" aria-live="polite"></div>

      <div class="cat-chat-chips" aria-label="Quick questions">
        <button type="button" class="cat-chip" data-chat-topic="services">Services</button>
        <button type="button" class="cat-chip" data-chat-topic="projects">Projects</button>
        <button type="button" class="cat-chip" data-chat-topic="skills">Skills &amp; CV</button>
        <button type="button" class="cat-chip" data-chat-topic="contact">Contact Info</button>
      </div>

      <form id="cat-chat-form" class="cat-chat-input-bar" autocomplete="off">
        <input type="text" id="cat-chat-input" class="cat-chat-input" placeholder="Ask about services, projects, or contact..." aria-label="Ask CodeKitty a question">
        <button type="submit" class="cat-chat-send" aria-label="Send message">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </form>
    `;

    document.body.appendChild(launcher);
    document.body.appendChild(chatWindow);
  }

  function initChatbotBehavior() {
    const launcher = document.getElementById('cat-chatbot-launcher');
    const chatWin = document.getElementById('cat-chat-window');
    const closeBtn = document.getElementById('cat-chat-close');
    const msgList = document.getElementById('cat-chat-messages');
    const form = document.getElementById('cat-chat-form');
    const input = document.getElementById('cat-chat-input');
    if (!launcher || !chatWin || !msgList) return;

    let greeted = false;

    const appendMessage = (sender, htmlText) => {
      const bubble = document.createElement('div');
      bubble.className = `cat-msg ${sender === 'user' ? 'cat-msg-user' : 'cat-msg-bot'}`;
      bubble.innerHTML = htmlText;
      msgList.appendChild(bubble);
      msgList.scrollTop = msgList.scrollHeight;
    };

    const toggleChat = (forceOpen) => {
      const shouldOpen = typeof forceOpen === 'boolean'
        ? forceOpen
        : !chatWin.classList.contains('is-open');

      chatWin.classList.toggle('is-open', shouldOpen);
      chatWin.setAttribute('aria-hidden', String(!shouldOpen));
      launcher.setAttribute('aria-expanded', String(shouldOpen));

      if (shouldOpen && !greeted) {
        greeted = true;
        appendMessage(
          'bot',
          'Meow! I&rsquo;m <strong>CodeKitty</strong>. Want to explore Ritwik&rsquo;s services, browse projects, or start a website together?'
        );
      }
      if (shouldOpen && input) {
        window.setTimeout(() => input.focus(), 160);
      }
    };

    launcher.addEventListener('click', () => toggleChat());

    if (closeBtn) {
      closeBtn.addEventListener('click', () => toggleChat(false));
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && chatWin.classList.contains('is-open')) {
        toggleChat(false);
        launcher.focus();
      }
    });

    chatWin.querySelectorAll('.cat-chip[data-chat-topic]').forEach((chip) => {
      chip.addEventListener('click', () => {
        const topic = chip.getAttribute('data-chat-topic');
        const label = chip.textContent.trim();
        appendMessage('user', escapeHtml(label));
        respondToQuery(topic, appendMessage);
      });
    });

    if (form && input) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        appendMessage('user', escapeHtml(text));
        input.value = '';
        respondToQuery(text, appendMessage);
      });
    }
  }

  function respondToQuery(rawQuery, appendMessage) {
    const q = rawQuery.toLowerCase();
    let reply = '';

    if (q.includes('service') || q.includes('offer') || q.includes('price') || q.includes('cost') || q.includes('build')) {
      reply =
        'Ritwik offers <strong>8 dedicated services</strong>: Website Development, Frontend Development, Responsive Design, Landing Pages, E-commerce Websites, Website Redesign, Portfolio Websites, and Maintenance. <br><a href="services.html" class="cat-reply-link">Explore all services &rarr;</a>';
    } else if (q.includes('project') || q.includes('work') || q.includes('portfolio') || q.includes('demo')) {
      reply =
        'You can filter projects across <strong>Landing Pages, Business Websites, E-commerce, and Creative Websites</strong> with interactive previews. <br><a href="projects.html" class="cat-reply-link">Watch My Work &rarr;</a>';
    } else if (q.includes('skill') || q.includes('cv') || q.includes('resume') || q.includes('tech') || q.includes('about')) {
      reply =
        'Core skills: <strong>HTML, CSS, JavaScript, Python, SQL, Git, and GitHub</strong>. You can also view Ritwik&rsquo;s creative workspace and download his CV! <br><a href="about.html" class="cat-reply-link">Visit About Page &rarr;</a>';
    } else if (q.includes('contact') || q.includes('phone') || q.includes('email') || q.includes('instagram') || q.includes('whatsapp') || q.includes('hire')) {
      reply =
        'Reach Ritwik directly:<br>&bull; Phone: <a href="tel:754464454546" class="cat-reply-link">754464454546</a><br>&bull; Email: <a href="mailto:ritwiksachdeva47@gmail.com" class="cat-reply-link">ritwiksachdeva47@gmail.com</a><br>&bull; Instagram: <a href="https://www.instagram.com/ritwik_sachdeva754/" target="_blank" rel="noopener noreferrer" class="cat-reply-link">@ritwik_sachdeva754</a><br><a href="contact.html" class="cat-reply-link">Open Contact Form &rarr;</a>';
    } else {
      reply =
        'Purr-fect question! Try asking about <strong>services</strong>, <strong>projects</strong>, <strong>skills &amp; CV</strong>, or <strong>contact details</strong> — or head straight to <a href="contact.html" class="cat-reply-link">Let&rsquo;s Connect &rarr;</a>.';
    }

    window.setTimeout(() => appendMessage('bot', reply), 220);
  }

  function escapeHtml(str) {
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }
})();
