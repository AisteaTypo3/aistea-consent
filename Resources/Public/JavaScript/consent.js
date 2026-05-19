(function () {
  const roots = document.querySelectorAll('.js-aisteaconsent');
  if (roots.length === 0) {
    return;
  }

  const readCookie = (name) => {
    const prefix = name + '=';
    return document.cookie
      .split(';')
      .map((part) => part.trim())
      .find((part) => part.indexOf(prefix) === 0)
      ?.slice(prefix.length) || '';
  };

  const writeCookie = (name, value, days) => {
    const expires = new Date(Date.now() + days * 24 * 60 * 60 * 1000).toUTCString();
    document.cookie = name + '=' + value + '; expires=' + expires + '; path=/; SameSite=Lax';
  };

  const clearCookie = (name) => {
    document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; SameSite=Lax';
  };

  const readState = (config) => {
    const raw = config.storageMode === 'local_storage'
      ? window.localStorage.getItem(config.storageKey)
      : readCookie(config.storageKey);

    if (!raw) {
      return null;
    }

    try {
      return JSON.parse(decodeURIComponent(raw));
    } catch (error) {
      console.error(error);
      return null;
    }
  };

  const clearState = (config) => {
    if (config.storageMode === 'local_storage') {
      window.localStorage.removeItem(config.storageKey);
      return;
    }
    clearCookie(config.storageKey);
  };

  const getRepromptDays = (config) => {
    const days = parseInt(config.repromptDays, 10);
    return Number.isFinite(days) && days > 0 ? days : 180;
  };

  const isStateExpired = (config, state) => {
    if (!state || !state.ts) {
      return false;
    }

    const maxAge = getRepromptDays(config) * 24 * 60 * 60;
    return (Math.floor(Date.now() / 1000) - state.ts) > maxAge;
  };

  const getStoredState = (config) => {
    const state = readState(config);
    if (!state) {
      return null;
    }

    if (isStateExpired(config, state)) {
      clearState(config);
      return null;
    }

    return state;
  };

  const writeState = (config, state) => {
    const payload = encodeURIComponent(JSON.stringify(state));
    if (config.storageMode === 'local_storage') {
      window.localStorage.setItem(config.storageKey, payload);
      return;
    }
    writeCookie(config.storageKey, payload, getRepromptDays(config));
  };

  const buildState = (config, categoryValues) => {
    const services = {};
    config.services.forEach((service) => {
      services[service.key] = !!categoryValues[service.category];
    });

    return {
      version: config.consentVersion,
      ts: Math.floor(Date.now() / 1000),
      categories: categoryValues,
      services: services,
    };
  };

  const emitUpdate = (root, state) => {
    window.dispatchEvent(new CustomEvent('aistea:consent.updated', {
      detail: state,
    }));
    root.dispatchEvent(new CustomEvent('aistea:consent.updated', {
      detail: state,
    }));
  };

  const isServiceAllowed = (state, serviceKey) => {
    return !!(state && state.services && state.services[serviceKey]);
  };

  const applyEmbedState = (serviceKey, allowed) => {
    document.querySelectorAll('[data-consent-service="' + serviceKey + '"]').forEach((element) => {
      const placeholderFor = element.getAttribute('data-consent-placeholder-for');
      if (placeholderFor) {
        element.hidden = allowed;
        return;
      }

      const consentSrc = element.getAttribute('data-consent-src');
      if (!consentSrc) {
        return;
      }

      if (allowed) {
        if (!element.getAttribute('src')) {
          element.setAttribute('src', consentSrc);
        }
        element.removeAttribute('data-consent-blocked');
        element.hidden = false;
        return;
      }

      element.setAttribute('data-consent-blocked', '1');
      if (element.tagName === 'IFRAME') {
        element.removeAttribute('src');
      }
      element.hidden = true;
    });
  };

  const applyScriptState = (serviceKey, allowed) => {
    if (!allowed) {
      return;
    }

    document.querySelectorAll('script[data-consent-service="' + serviceKey + '"]').forEach((script) => {
      if (script.dataset.consentExecuted === '1') {
        return;
      }

      const runtimeScript = document.createElement('script');
      const consentSrc = script.getAttribute('data-consent-src');
      const consentType = script.getAttribute('data-consent-type');

      runtimeScript.dataset.consentService = serviceKey;
      runtimeScript.dataset.consentExecuted = '1';
      runtimeScript.type = consentType || 'text/javascript';

      if (script.hasAttribute('async')) {
        runtimeScript.async = true;
      }
      if (script.hasAttribute('defer')) {
        runtimeScript.defer = true;
      }
      if (script.hasAttribute('crossorigin')) {
        runtimeScript.crossOrigin = script.getAttribute('crossorigin') || 'anonymous';
      }
      if (script.hasAttribute('referrerpolicy')) {
        runtimeScript.referrerPolicy = script.getAttribute('referrerpolicy') || '';
      }

      if (consentSrc) {
        runtimeScript.src = consentSrc;
      } else {
        runtimeScript.textContent = script.textContent;
      }

      script.dataset.consentExecuted = '1';
      script.parentNode?.insertBefore(runtimeScript, script.nextSibling);
    });
  };

  const requiresReloadForRevocation = (config, previousState, nextState) => {
    if (!previousState || !previousState.services) {
      return false;
    }

    return (config.services || []).some((service) => {
      const wasAllowed = !!previousState.services[service.key];
      const isAllowed = !!(nextState.services && nextState.services[service.key]);

      if (!wasAllowed || isAllowed) {
        return false;
      }

      if (service.runtimeLoader) {
        return true;
      }

      return document.querySelector('script[data-consent-service="' + service.key + '"][data-consent-executed="1"]') !== null;
    });
  };

  const normalizeBaseUrl = (value) => {
    if (!value) {
      return '';
    }
    return value.endsWith('/') ? value : value + '/';
  };

  const loadRuntimeService = (service) => {
    if (!service || !service.runtimeLoader) {
      return;
    }

    if (service.runtimeLoader === 'matomo') {
      const baseUrl = normalizeBaseUrl(service.runtimeUrl || '');
      const siteId = service.runtimeIdentifier || '';
      if (!baseUrl || !siteId || window.__acMatomoLoaded) {
        return;
      }

      window.__acMatomoLoaded = true;
      window._paq = window._paq || [];
      window._paq.push(['setTrackerUrl', baseUrl + 'matomo.php']);
      window._paq.push(['setSiteId', siteId]);
      window._paq.push(['trackPageView']);
      window._paq.push(['enableLinkTracking']);

      const script = document.createElement('script');
      script.async = true;
      script.src = baseUrl + 'matomo.js';
      script.dataset.consentService = service.key;
      document.head.appendChild(script);
      return;
    }

    if (service.runtimeLoader === 'ga4') {
      const measurementId = service.runtimeIdentifier || '';
      if (!measurementId || window.__acGa4Loaded) {
        return;
      }

      window.__acGa4Loaded = true;
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () {
        window.dataLayer.push(arguments);
      };
      window.gtag('js', new Date());
      window.gtag('config', measurementId);

      const script = document.createElement('script');
      script.async = true;
      script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(measurementId);
      script.dataset.consentService = service.key;
      document.head.appendChild(script);
      return;
    }

    if (service.runtimeLoader === 'gtm') {
      const containerId = service.runtimeIdentifier || '';
      if (!containerId || window.__acGtmLoaded) {
        return;
      }

      window.__acGtmLoaded = true;
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js',
      });

      const script = document.createElement('script');
      script.async = true;
      script.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(containerId);
      script.dataset.consentService = service.key;
      document.head.appendChild(script);
    }
  };

  const applyRequiredToggles = (state) => {
    const categories = state && state.categories ? state.categories : {};

    document.querySelectorAll('[data-consent-requires]').forEach((element) => {
      const requiredCategory = element.getAttribute('data-consent-requires');
      if (!requiredCategory) {
        return;
      }
      element.hidden = !categories[requiredCategory];
    });
  };

  const applyServiceState = (config, state) => {
    applyRequiredToggles(state);

    (config.services || []).forEach((service) => {
      const allowed = isServiceAllowed(state, service.key);
      applyEmbedState(service.key, allowed);
      applyScriptState(service.key, allowed);
      if (allowed) {
        loadRuntimeService(service);
      }
    });
  };

  roots.forEach((root) => {
    const config = JSON.parse(root.dataset.consentConfig || '{}');
    const banner = root.querySelector('[data-ac-banner]');
    const modal = root.querySelector('[data-ac-modal]');
    const backdrop = root.querySelector('[data-ac-backdrop]');
    const reopenButton = root.querySelector('.ac-consent__reopen');
    const categoryInputs = root.querySelectorAll('[data-ac-category]');

    const showBanner = () => {
      banner.hidden = false;
      if (reopenButton) {
        reopenButton.hidden = true;
      }
    };

    const hideBanner = () => {
      banner.hidden = true;
      if (reopenButton) {
        reopenButton.hidden = false;
      }
    };

    const openModal = () => {
      if (banner) {
        banner.hidden = true;
      }
      modal.hidden = false;
      backdrop.hidden = false;
      document.documentElement.classList.add('ac-consent-open');
    };

    const closeModal = () => {
      modal.hidden = true;
      backdrop.hidden = true;
      document.documentElement.classList.remove('ac-consent-open');

      if (!getStoredState(config)) {
        showBanner();
      }
    };

    const syncInputs = (state) => {
      categoryInputs.forEach((input) => {
        const key = input.getAttribute('data-ac-category');
        if (!key || input.disabled) {
          return;
        }
        input.checked = !!state.categories[key];
      });
    };

    const saveState = (state) => {
      const previousState = getStoredState(config);
      const shouldReload = requiresReloadForRevocation(config, previousState, state);

      writeState(config, state);
      hideBanner();
      closeModal();
      applyServiceState(config, state);
      emitUpdate(root, state);

      if (shouldReload) {
        window.location.reload();
      }
    };

    const savedState = getStoredState(config);
    const isValidState = savedState && savedState.version === config.consentVersion;

    if (isValidState) {
      hideBanner();
      syncInputs(savedState);
      applyServiceState(config, savedState);
      emitUpdate(root, savedState);
    } else {
      applyServiceState(config, buildState(config, { necessary: true }));
      showBanner();
      closeModal();
    }

    root.querySelectorAll('[data-ac-action]').forEach((button) => {
      button.addEventListener('click', () => {
        const action = button.getAttribute('data-ac-action');

        if (action === 'open-preferences' || action === 'reopen') {
          openModal();
          return;
        }

        if (action === 'close-preferences') {
          closeModal();
          return;
        }

        if (action === 'accept-all') {
          const categories = { necessary: true };
          config.categories.forEach((category) => {
            categories[category.key] = true;
          });
          saveState(buildState(config, categories));
          syncInputs(buildState(config, categories));
          return;
        }

        if (action === 'reject-all') {
          const categories = { necessary: true };
          config.categories.forEach((category) => {
            categories[category.key] = !!category.required;
          });
          saveState(buildState(config, categories));
          syncInputs(buildState(config, categories));
          return;
        }

        if (action === 'save-preferences') {
          const categories = { necessary: true };
          categoryInputs.forEach((input) => {
            const key = input.getAttribute('data-ac-category');
            if (!key) {
              return;
            }
            categories[key] = input.disabled ? true : input.checked;
          });
          saveState(buildState(config, categories));
        }
      });
    });

    backdrop?.addEventListener('click', closeModal);

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-ac-open-consent]');
      if (!trigger) {
        return;
      }
      event.preventDefault();
      openModal();
    });
  });
})();
