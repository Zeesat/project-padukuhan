import { initFlashNotices } from './modules/flash-notice';
import { initMobileNav } from './modules/mobile-nav';
import { initConfirmDialogs } from './modules/confirm-dialog';
import { initPasswordToggles } from './modules/password-toggle';
import { initSurveyBuilder } from './modules/survey-builder';

document.addEventListener('DOMContentLoaded', () => {
    initFlashNotices();
    initMobileNav();
    initConfirmDialogs();
    initPasswordToggles();
    initSurveyBuilder();
});
