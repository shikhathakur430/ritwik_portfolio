/**
 * RITWIK SACHDEVA PORTFOLIO - FUTURISTIC ROBOT CHATBOT MASCOT
 * Renders the transparent robot mascot sticker at the bottom-left corner
 * (beside the vertical floating dock) and an interactive themed chat window.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    injectChatbotUI();
    initChatbotBehavior();
  });

  function injectChatbotUI() {
    if (document.getElementById('robot-chatbot-launcher')) return;

    const launcher = document.createElement('button');
    launcher.id = 'robot-chatbot-launcher';
    launcher.type = 'button';
    launcher.className = 'robot-sticker-btn';
    launcher.setAttribute('aria-label', 'Open Robot Assistant — Hey! Need help?');
    launcher.setAttribute('aria-expanded', 'false');
    launcher.setAttribute('aria-controls', 'robot-chat-window');
    launcher.setAttribute('data-tooltip', 'Hey! Need help?');

    launcher.innerHTML = `
      <img
        src="assets/images/robot-chatbot.png"
        alt="Cute futuristic robot chatbot mascot"
        class="robot-sticker-img"
      >
    `;

    const chatWindow = document.createElement('section');
    chatWindow.id = 'robot-chat-window';
    chatWindow.className = 'robot-chat-window';
    chatWindow.setAttribute('role', 'dialog');
    chatWindow.setAttribute('aria-label', 'Futuristic Robot Portfolio Assistant');
    chatWindow.setAttribute('aria-hidden', 'true');

    chatWindow.innerHTML = `
      <header class="robot-chat-header">
        <div class="robot-chat-title-wrap">
          <span class="robot-chat-avatar" aria-hidden="true">
            <img src="assets/images/robot-chatbot.png" alt="" width="28" height="28">
          </span>
          <div>
            <div class="robot-chat-title">RoboBot Assistant</div>
            <div class="robot-chat-status">Helping you explore Ritwik&rsquo;s strategy work</div>
          </div>
        </div>
        <button type="button" id="robot-chat-close" class="robot-chat-close" aria-label="Close chat window">&times;</button>
      </header>

      <div id="robot-chat-messages" class="robot-chat-messages" aria-live="polite"></div>

      <div class="robot-chat-chips" aria-label="Quick questions">
        <button type="button" class="robot-chip" data-chat-topic="services">Services</button>
        <button type="button" class="robot-chip" data-chat-topic="projects">Case Studies</button>
        <button type="button" class="robot-chip" data-chat-topic="skills">Expertise &amp; CV</button>
        <button type="button" class="robot-chip" data-chat-topic="contact">Contact Info</button>
      </div>

      <form id="robot-chat-form" class="robot-chat-input-bar" autocomplete="off">
        <input type="text" id="robot-chat-input" class="robot-chat-input" placeholder="Ask about services, case studies, or contact..." aria-label="Ask RoboBot a question">
        <button type="submit" class="robot-chat-send" aria-label="Send message">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </form>
    `;

    document.body.appendChild(launcher);
    document.body.appendChild(chatWindow);
  }

  function initChatbotBehavior() {
    const launcher = document.getElementById('robot-chatbot-launcher');
    const chatWin = document.getElementById('robot-chat-window');
    const closeBtn = document.getElementById('robot-chat-close');
    const msgList = document.getElementById('robot-chat-messages');
    const form = document.getElementById('robot-chat-form');
    const input = document.getElementById('robot-chat-input');
    if (!launcher || !chatWin || !msgList) return;

    let greeted = false;

    const appendMessage = (sender, htmlText) => {
      const bubble = document.createElement('div');
      bubble.className = `robot-msg ${sender === 'user' ? 'robot-msg-user' : 'robot-msg-bot'}`;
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
          'Hey there! I&rsquo;m <strong>RoboBot</strong>. Want to explore Ritwik&rsquo;s marketing services, browse case studies, or grow your brand together?'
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

    chatWin.querySelectorAll('.robot-chip[data-chat-topic]').forEach((chip) => {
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

    if (q.includes('service') || q.includes('offer') || q.includes('price') || q.includes('cost') || q.includes('strategy') || q.includes('market')) {
      reply =
        'Ritwik offers <strong>8 dedicated marketing services</strong>: Brand Strategy, Digital Marketing, Campaign Planning, Content Marketing, Social Media Strategy, Conversion &amp; Funnel Audits, Market &amp; Audience Research, and Retainer Advisory. <br><a href="services.html" class="robot-reply-link">Explore all services &rarr;</a>';
    } else if (q.includes('project') || q.includes('case') || q.includes('work') || q.includes('portfolio') || q.includes('campaign')) {
      reply =
        'You can filter case studies across <strong>Launch Campaigns, Brand Strategy, E-commerce Growth, and Creative Strategy</strong> with interactive briefs. <br><a href="projects.html" class="robot-reply-link">View Case Studies &rarr;</a>';
    } else if (q.includes('skill') || q.includes('cv') || q.includes('resume') || q.includes('expert') || q.includes('about')) {
      reply =
        'Core expertise: <strong>Brand Strategy, Content Marketing, Social Media Strategy, Digital Campaigns, Market Research, Audience Positioning, and Analytics Insights</strong>. You can also view Ritwik&rsquo;s workspace and download his CV! <br><a href="about.html" class="robot-reply-link">Visit About Page &rarr;</a>';
    } else if (q.includes('contact') || q.includes('phone') || q.includes('email') || q.includes('instagram') || q.includes('whatsapp') || q.includes('hire')) {
      reply =
        'Reach Ritwik directly:<br>&bull; Phone: <a href="tel:9289626986" class="robot-reply-link">9289626986</a><br>&bull; Email: <a href="mailto:ritwiksachdeva47@gmail.com" class="robot-reply-link">ritwiksachdeva47@gmail.com</a><br>&bull; Instagram: <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer" class="robot-reply-link">@ritwik_sachdeva_official</a><br><a href="contact.html" class="robot-reply-link">Open Contact Form &rarr;</a>';
    } else {
      reply =
        'Great question! Try asking about <strong>services</strong>, <strong>case studies</strong>, <strong>expertise &amp; CV</strong>, or <strong>contact details</strong> &mdash; or head straight to <a href="contact.html" class="robot-reply-link">Let&rsquo;s Connect &rarr;</a>.';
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
