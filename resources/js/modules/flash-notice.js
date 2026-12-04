export function initFlashNotices() {
    const stack = document.querySelector('[data-flash-stack]');
    if (!stack) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const notices = Array.from(stack.querySelectorAll('[data-flash-notice]'));

    const dismissNotice = (notice) => {
        if (!notice || notice.dataset.dismissed === 'true') {
            return;
        }
        notice.dataset.dismissed = 'true';

        if (prefersReducedMotion) {
            notice.remove();
            return;
        }

        notice.classList.add('is-leaving');
        window.setTimeout(() => {
            notice.remove();
        }, 220);
    };

    notices.forEach((notice) => {
        if (!prefersReducedMotion) {
            notice.classList.add('is-entering');
            window.requestAnimationFrame(() => {
                notice.classList.remove('is-entering');
            });
        }

        const closeBtn = notice.querySelector('[data-flash-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => dismissNotice(notice));
        }

        const autoDismissMs = Number.parseInt(notice.dataset.autoDismiss ?? '0', 10);
        if (autoDismissMs > 0) {
            let timerId = window.setTimeout(() => dismissNotice(notice), autoDismissMs);

            notice.addEventListener('mouseenter', () => {
                window.clearTimeout(timerId);
            });

            notice.addEventListener('mouseleave', () => {
                if (notice.dataset.dismissed !== 'true') {
                    timerId = window.setTimeout(() => dismissNotice(notice), 2500);
                }
            });
        }
    });
}
