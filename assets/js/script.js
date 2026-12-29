const startHeroNameTyping = () => {
  const lines = Array.from(document.querySelectorAll('.hero-name [data-typewriter]'));
  if (!lines.length) {
    return;
  }

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    lines.forEach((line) => {
      line.classList.remove('is-typing');
      line.classList.add('is-typed');
    });
    return;
  }

  const text = lines.map((line) => line.textContent.trim());
  lines.forEach((line) => {
    line.textContent = '';
  });

  let lineIndex = 0;
  let characterIndex = 0;

  const typeNextCharacter = () => {
    const line = lines[lineIndex];

    if (characterIndex >= text[lineIndex].length) {
      line.classList.remove('is-typing');
      line.classList.add('is-typed');
      lineIndex += 1;
      characterIndex = 0;

      if (lineIndex >= lines.length) {
        return;
      }

      lines[lineIndex].classList.add('is-typing');
      window.setTimeout(typeNextCharacter, 180);
      return;
    }

    line.textContent += text[lineIndex][characterIndex];
    characterIndex += 1;
    window.setTimeout(typeNextCharacter, 95);
  };

  lines[0].classList.add('is-typing');
  typeNextCharacter();
};

const siteLoader = document.querySelector('.site-loader');

if (siteLoader) {
  const preloadPageImages = () => {
    const imageUrls = Array.from(document.images)
      .map((image) => image.currentSrc || image.src)
      .filter((url) => url && !url.endsWith('#'));

    const uniqueUrls = Array.from(new Set(imageUrls));

    const loads = uniqueUrls.map((url) => new Promise((resolve) => {
      const image = new Image();
      image.onload = () => {
        if (typeof image.decode === 'function') {
          image.decode().catch(() => {}).finally(resolve);
        } else {
          resolve();
        }
      };
      image.onerror = resolve;
      image.src = url;
    }));

    return Promise.race([
      Promise.all(loads),
      new Promise((resolve) => window.setTimeout(resolve, 15000))
    ]);
  };

  const finishLoading = async () => {
    await preloadPageImages();
    const startedAt = Number(document.documentElement.dataset.loaderStartedAt);
    const elapsed = Number.isFinite(startedAt) ? Date.now() - startedAt : 0;
    const delay = Math.max(0, 3000 - elapsed);

    window.setTimeout(() => {
      document.documentElement.classList.remove('is-loading');
      document.documentElement.classList.add('is-loaded');
      siteLoader.setAttribute('aria-hidden', 'true');

      let typingStarted = false;
      const startTypingOnce = () => {
        if (typingStarted) {
          return;
        }

        typingStarted = true;
        startHeroNameTyping();
      };

      const onLoaderFade = (event) => {
        if (event.target === siteLoader && event.propertyName === 'opacity') {
          siteLoader.removeEventListener('transitionend', onLoaderFade);
          startTypingOnce();
        }
      };

      siteLoader.addEventListener('transitionend', onLoaderFade);
      window.setTimeout(startTypingOnce, 600);
    }, delay);
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', finishLoading, { once: true });
  } else {
    finishLoading();
  }
} else {
  startHeroNameTyping();
}

// Update the footer year automatically.
const year = document.querySelector('#year');
if (year) {
  year.textContent = new Date().getFullYear();
}

// Animated constellation starfield background.
const dnaCanvas = document.querySelector('.dna-background');

if (dnaCanvas) {
  const dnaContext = dnaCanvas.getContext('2d');
  const starPointer = { x: -1000, y: -1000, active: false };
  let canvasWidth = 0;
  let canvasHeight = 0;
  let stars = [];
  let previousTime = 0;

  const createStars = () => {
    const starCount = Math.min(180, Math.max(80, Math.round((canvasWidth * canvasHeight) / 9000)));
    stars = Array.from({ length: starCount }, (_, index) => ({
      x: Math.random() * canvasWidth,
      y: Math.random() * canvasHeight,
      radius: index % 10 === 0 ? 2.4 : 1 + Math.random() * 1.4,
      speedX: (Math.random() - 0.5) * 18,
      speedY: (Math.random() - 0.5) * 18,
      pulse: Math.random() * Math.PI * 2
    }));
  };

  const resizeStarCanvas = () => {
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    canvasWidth = window.innerWidth;
    canvasHeight = window.innerHeight;
    dnaCanvas.width = Math.round(canvasWidth * ratio);
    dnaCanvas.height = Math.round(canvasHeight * ratio);
    dnaCanvas.style.width = `${canvasWidth}px`;
    dnaCanvas.style.height = `${canvasHeight}px`;
    dnaContext.setTransform(ratio, 0, 0, ratio, 0, 0);
    createStars();
  };

  const drawConstellation = (time) => {
    const delta = Math.min((time - previousTime) / 1000, 0.035);
    previousTime = time;
    dnaContext.clearRect(0, 0, canvasWidth, canvasHeight);

    const isDark = document.documentElement.dataset.theme === 'dark';
    const hasSplitLogin = Boolean(document.querySelector('.auth-wrapper'));
    const defaultStarColor = isDark ? 'rgba(255, 255, 255, .95)' : 'rgba(35, 45, 55, .88)';
    const defaultLineColor = isDark ? 'rgba(255, 255, 255, .34)' : 'rgba(35, 45, 55, .30)';
    const lineColor = defaultLineColor;
    const connectionDistance = canvasWidth < 650 ? 105 : 140;
    const cursorRadius = 145;

    for (const star of stars) {
      const distanceFromPointer = starPointer.active
        ? Math.hypot(star.x - starPointer.x, star.y - starPointer.y)
        : Infinity;
      const zoomStrength = distanceFromPointer < cursorRadius
        ? 1 - distanceFromPointer / cursorRadius
        : 0;

      if (zoomStrength > 0) {
        const directionX = (star.x - starPointer.x) / Math.max(distanceFromPointer, 1);
        const directionY = (star.y - starPointer.y) / Math.max(distanceFromPointer, 1);
        star.x += directionX * zoomStrength * delta * 55;
        star.y += directionY * zoomStrength * delta * 55;
      }

      star.x += star.speedX * delta;
      star.y += star.speedY * delta;
      star.pulse += delta * 1.4;

      if (star.x < -5) star.x = canvasWidth + 5;
      if (star.x > canvasWidth + 5) star.x = -5;
      if (star.y < -5) star.y = canvasHeight + 5;
      if (star.y > canvasHeight + 5) star.y = -5;
    }

    dnaContext.lineWidth = 1;

    for (let i = 0; i < stars.length; i += 1) {
      const star = stars[i];

      for (let j = i + 1; j < stars.length; j += 1) {
        const neighbor = stars[j];
        const distance = Math.hypot(star.x - neighbor.x, star.y - neighbor.y);

        if (distance < connectionDistance) {
          const opacity = 1 - distance / connectionDistance;
          const midpointIsLeft = (star.x + neighbor.x) / 2 < canvasWidth / 2;
          dnaContext.strokeStyle = hasSplitLogin
            ? (midpointIsLeft
              ? `rgba(255, 255, 255, ${opacity * 0.28})`
              : `rgba(35, 45, 55, ${opacity * 0.24})`)
            : (isDark
              ? `rgba(255, 255, 255, ${opacity * 0.22})`
              : `rgba(35, 45, 55, ${opacity * 0.18})`);
          dnaContext.beginPath();
          dnaContext.moveTo(star.x, star.y);
          dnaContext.lineTo(neighbor.x, neighbor.y);
          dnaContext.stroke();
        }
      }

      const distanceFromPointer = starPointer.active
        ? Math.hypot(star.x - starPointer.x, star.y - starPointer.y)
        : Infinity;
      const zoomStrength = distanceFromPointer < cursorRadius
        ? 1 - distanceFromPointer / cursorRadius
        : 0;
      const glow = 1 + Math.sin(star.pulse) * 0.18 + zoomStrength * 1.8;

      dnaContext.fillStyle = hasSplitLogin
        ? (star.x < canvasWidth / 2
          ? 'rgba(255, 255, 255, .95)'
          : 'rgba(35, 45, 55, .88)')
        : defaultStarColor;
      dnaContext.beginPath();
      dnaContext.arc(star.x, star.y, star.radius * glow, 0, Math.PI * 2);
      dnaContext.fill();
    }

    dnaContext.strokeStyle = lineColor;

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      window.requestAnimationFrame(drawConstellation);
    }
  };

  window.addEventListener('resize', resizeStarCanvas);
  window.addEventListener('pointermove', (event) => {
    starPointer.x = event.clientX;
    starPointer.y = event.clientY;
    starPointer.active = event.pointerType === 'mouse';
  });
  document.documentElement.addEventListener('pointerleave', () => {
    starPointer.active = false;
  });

  resizeStarCanvas();
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    drawConstellation(0);
  } else {
    window.requestAnimationFrame(drawConstellation);
  }
}

// Navbar theme toggle.
const themeToggle = document.querySelector('.theme-toggle');
const themeToggleIcon = themeToggle && themeToggle.querySelector('.theme-toggle-icon');

const updateThemeToggle = () => {
  if (!themeToggle) {
    return;
  }

  const isDark = document.documentElement.dataset.theme === 'dark';
  themeToggle.setAttribute('aria-pressed', String(isDark));
  themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
};

updateThemeToggle();

if (themeToggle) {
  themeToggle.addEventListener('click', () => {
    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = nextTheme;
    localStorage.setItem('portfolio-theme', nextTheme);
    updateThemeToggle();
    themeToggle.classList.remove('is-switching');
    void themeToggle.offsetWidth;
    themeToggle.classList.add('is-switching');
    window.setTimeout(() => themeToggle.classList.remove('is-switching'), 450);
  });
}

// Reveal the alternate portrait inside a circle that follows the cursor.
const portraitFrame = document.querySelector('.portrait-frame');

if (portraitFrame) {
  const updateRevealPosition = (event) => {
    const bounds = portraitFrame.getBoundingClientRect();
    const x = Math.max(0, Math.min(bounds.width, event.clientX - bounds.left));
    const y = Math.max(0, Math.min(bounds.height, event.clientY - bounds.top));

    portraitFrame.style.setProperty('--reveal-x', `${x}px`);
    portraitFrame.style.setProperty('--reveal-y', `${y}px`);
  };

  portraitFrame.addEventListener('pointerenter', (event) => {
    if (event.pointerType === 'mouse') {
      updateRevealPosition(event);
      portraitFrame.classList.add('is-revealing');
    }
  });

  portraitFrame.addEventListener('pointermove', (event) => {
    if (event.pointerType === 'mouse') {
      updateRevealPosition(event);
    }
  });

  portraitFrame.addEventListener('pointerleave', () => {
    portraitFrame.classList.remove('is-revealing');
  });

  portraitFrame.addEventListener('pointerdown', (event) => {
    if (event.pointerType !== 'mouse') {
      updateRevealPosition(event);
      const isRevealing = portraitFrame.classList.toggle('is-revealing');
      portraitFrame.setAttribute('aria-pressed', String(isRevealing));
    }
  });

  portraitFrame.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' && event.key !== ' ') {
      return;
    }

    event.preventDefault();
    const isRevealing = portraitFrame.classList.toggle('is-revealing');
    portraitFrame.setAttribute('aria-pressed', String(isRevealing));
    portraitFrame.setAttribute(
      'aria-label',
      isRevealing ? 'Hide alternate profile photo' : 'Show alternate profile photo'
    );
  });
}

// Flip the About profile card with touch or keyboard input.
const aboutFlipCard = document.querySelector('.about-flip-card');

if (aboutFlipCard) {
  const toggleAboutCard = () => {
    const isFlipped = aboutFlipCard.classList.toggle('is-flipped');
    aboutFlipCard.setAttribute('aria-pressed', String(isFlipped));
    aboutFlipCard.setAttribute(
      'aria-label',
      isFlipped ? 'Show first profile image' : 'Flip profile image'
    );
  };

  aboutFlipCard.addEventListener('click', toggleAboutCard);
  aboutFlipCard.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      toggleAboutCard();
    }
  });
}

// Mobile navigation.
const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

const navLinkItems = navLinks
  ? Array.from(navLinks.querySelectorAll('a[href^="#"]'))
  : [];

if ('IntersectionObserver' in window && navLinkItems.length) {
  const navSectionObserver = new IntersectionObserver((entries) => {
    const visibleEntry = entries
      .filter((entry) => entry.isIntersecting)
      .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

    if (!visibleEntry) {
      return;
    }

    navLinkItems.forEach((link) => {
      link.classList.toggle('active', link.hash === `#${visibleEntry.target.id}`);
    });
  }, {
    rootMargin: '-20% 0px -55% 0px',
    threshold: [0.05, 0.15, 0.35]
  });

  navLinkItems.forEach((link) => {
    const section = document.querySelector(link.hash);
    if (section) {
      navSectionObserver.observe(section);
    }
  });
}

function scrollToCenteredElement(element) {
  const bounds = element.getBoundingClientRect();
  const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
  const targetTop = window.scrollY + bounds.top - (window.innerHeight - bounds.height) / 2;

  window.scrollTo({
    top: Math.max(0, Math.min(targetTop, maxScroll)),
    behavior: 'smooth'
  });
}

const navCta = document.querySelector('.nav-cta');

if (navCta) {
  navCta.addEventListener('click', (event) => {
    const target = document.getElementById('contact');
    if (!target) {
      return;
    }

    event.preventDefault();
    const scrollTarget = target.querySelector('.contact-form-wrapper') || target;
    scrollToCenteredElement(scrollTarget);

    if (window.location.hash !== '#contact') {
      window.history.pushState(null, '', '#contact');
    }
  });
}

if (menuToggle && navLinks) {
  menuToggle.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
  });

  navLinks.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', (event) => {
      const target = document.getElementById(link.hash.slice(1));

      if (target) {
        event.preventDefault();
        let scrollTarget = target;

        if (target.id === 'contact') {
          scrollTarget = target.querySelector('.contact-form-wrapper') || target;
        } else if (target.id === 'projects') {
          scrollTarget = target.querySelector('.project-marquee') || target;
        }

        scrollToCenteredElement(scrollTarget);

        if (window.location.hash !== link.hash) {
          window.history.pushState(null, '', link.hash);
        }
      }

      navLinks.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
    });
  });
}

// Keep the moving project carousel still while a card is hovered.
const projectTrack = document.querySelector('.project-track');
const projectCards = document.querySelectorAll('.project-card');

function setProjectCardHovered(card, isHovered) {
  card.classList.toggle('is-hovered', isHovered);

  if (projectTrack) {
    const hasHoveredCard = Array.from(projectCards).some((projectCard) =>
      projectCard.classList.contains('is-hovered')
    );
    projectTrack.classList.toggle('is-paused', hasHoveredCard);
  }

  const image = card.querySelector('.project-image img');
  if (!image) {
    return;
  }

  image.style.filter = isHovered ? 'grayscale(0%) saturate(1.25)' : '';
  image.style.transform = isHovered ? 'scale(1.12)' : '';
  image.style.opacity = isHovered ? '1' : '';
}

if (window.matchMedia('(hover: hover)').matches) {
  projectCards.forEach((card) => {
    card.addEventListener('pointerenter', () => setProjectCardHovered(card, true));
    card.addEventListener('pointerleave', () => setProjectCardHovered(card, false));
  });
} else {
  projectCards.forEach((card) => {
    card.addEventListener('click', (event) => {
      if (event.target instanceof Element && event.target.closest('a, button')) {
        return;
      }

      const shouldHover = !card.classList.contains('is-hovered');
      projectCards.forEach((otherCard) => {
        setProjectCardHovered(otherCard, otherCard === card && shouldHover);
      });
    });
  });
}

const projectLightbox = document.querySelector('#project-lightbox');
const projectLightboxImage = document.querySelector('#project-lightbox-image');
const projectLightboxTitle = document.querySelector('#project-lightbox-title');
const projectLightboxClose = document.querySelector('.project-lightbox-close');

if (
  projectLightbox &&
  projectLightboxImage &&
  projectLightboxTitle &&
  projectLightboxClose &&
  projectTrack &&
  typeof projectLightbox.showModal === 'function'
) {
  projectTrack.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
      return;
    }

    const trigger = event.target.closest('.project-preview-trigger');
    if (!trigger) {
      return;
    }

    const card = trigger.closest('.project-card');
    const image = card && card.querySelector('.project-image img');
    const title = card && card.querySelector('.project-info h3');

    if (!image || !title) {
      console.error('Project preview is missing its image or title.');
      return;
    }

    projectLightboxImage.src = image.currentSrc || image.src;
    projectLightboxImage.alt = image.alt;
    projectLightboxTitle.textContent = title.textContent;
    projectLightbox.showModal();
  });

  projectLightboxClose.addEventListener('click', () => projectLightbox.close());
  projectLightbox.addEventListener('click', (event) => {
    if (event.target === projectLightbox) {
      projectLightbox.close();
    }
  });
} else {
  console.error('Project preview dialog is unavailable.');
}

// Reveal content as it enters the viewport.
const revealElements = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window && revealElements.length) {
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  revealElements.forEach((element) => revealObserver.observe(element));
} else {
  revealElements.forEach((element) => element.classList.add('visible'));
}


