 (function() {
        const input = document.getElementById('globalSearchInput');
        const clearBtn = document.getElementById('searchClearBtn');
        if (!input || !clearBtn) return;

        input.addEventListener('input', function() {
            clearBtn.classList.toggle('hidden', this.value.length === 0);
        });
    })();


    (function() {
        const tip = document.getElementById('js-tooltip-global');
        if (!tip) return;

        let hideTimer = null;

        /**
         * Position and show the tooltip anchored below `target`.
         * Uses fixed positioning so it's never clipped by any parent.
         */
        function show(target) {
            const text = target.dataset.tooltip;
            if (!text) return;

            clearTimeout(hideTimer);

            tip.textContent = text;
            tip.style.display = 'block';

            // Force reflow so the transition fires properly on the first show
            tip.getBoundingClientRect();

            const rect = target.getBoundingClientRect();
            const tipW = tip.offsetWidth;
            const tipH = tip.offsetHeight;

            // Center below the element, 6px gap
            let left = rect.left + rect.width / 2 - tipW / 2;
            let top = rect.bottom + 6;

            // Flip above if it would overflow the bottom of the viewport
            if (top + tipH > window.innerHeight - 8) {
                top = rect.top - tipH - 6;
            }

            // Clamp horizontally within the viewport (8px safe margin)
            left = Math.max(8, Math.min(left, window.innerWidth - tipW - 8));

            tip.style.left = left + 'px';
            tip.style.top = top + 'px';
            tip.style.opacity = '1';
            tip.style.transform = 'translateY(0)';
        }

        /**
         * Fade the tooltip out, then hide it from layout.
         */
        function hide() {
            tip.style.opacity = '0';
            tip.style.transform = 'translateY(4px)';
            hideTimer = setTimeout(function() {
                tip.style.display = 'none';
            }, 160); // matches transition duration
        }

        // ── Event delegation: one listener handles every .js-tooltip element,
        //    including ones added to the DOM after page load. ──────────────────

        document.addEventListener('mouseover', function(e) {
            const target = e.target.closest('.js-tooltip');
            if (!target) return;
            show(target);
        });

        document.addEventListener('mouseout', function(e) {
            const target = e.target.closest('.js-tooltip');
            if (!target) return;
            // Ignore if the mouse is still inside the element (moving to a child)
            if (target.contains(e.relatedTarget)) return;
            hide();
        });

        // Hide when the window loses focus (e.g. user switches tabs)
        window.addEventListener('blur', hide);

        // Hide on scroll so the tooltip doesn't drift from its anchor
        window.addEventListener('scroll', hide, true);
    })();