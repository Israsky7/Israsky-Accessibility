(function () {
    const storageKey = 'iactPreferences';
    const defaultState = {
        fontSize: 100,
        contrast: false,
        underline: false,
    };

    const getState = () => {
        try {
            const stored = JSON.parse(window.localStorage.getItem(storageKey));
            return Object.assign({}, defaultState, stored || {});
        } catch (error) {
            return Object.assign({}, defaultState);
        }
    };

    const saveState = (state) => {
        window.localStorage.setItem(storageKey, JSON.stringify(state));
    };

    const applyState = (state) => {
        const root = document.documentElement;
        const body = document.body;
        root.style.fontSize = `${state.fontSize}%`;
        body.classList.toggle('iact-contrast', state.contrast);
        body.classList.toggle('iact-underline', state.underline);
    };

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

    const init = () => {
        const settings = window.iactSettings || { minFont: 90, maxFont: 130 };
        const state = getState();

        state.fontSize = clamp(state.fontSize, settings.minFont, settings.maxFont);
        applyState(state);

        document.querySelectorAll('[data-iact-action]').forEach((button) => {
            button.addEventListener('click', () => {
                switch (button.dataset.iactAction) {
                    case 'increase':
                        state.fontSize = clamp(state.fontSize + 10, settings.minFont, settings.maxFont);
                        break;
                    case 'decrease':
                        state.fontSize = clamp(state.fontSize - 10, settings.minFont, settings.maxFont);
                        break;
                    case 'reset':
                        state.fontSize = 100;
                        break;
                    case 'contrast':
                        state.contrast = !state.contrast;
                        break;
                    case 'underline':
                        state.underline = !state.underline;
                        break;
                    default:
                        break;
                }

                applyState(state);
                saveState(state);
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
