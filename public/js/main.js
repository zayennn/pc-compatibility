/* ============================================================
   MAIN — bootstraps all feature modules
   ============================================================ */

import { initNavigation } from "./navigation.js";
import { initSearch } from "./search.js";
import { initFilters } from "./filters.js";
import {
  initModals,
  initDropdowns,
  initTabs,
  initPasswordToggles,
  initPasswordStrength,
  initToasts,
  initFormValidation,
} from "./interactions.js";

import { initHome } from "./home.js";
import { initGames } from "./games.js";
import { initGameDetail } from "./game-detail.js";
import { initChecker } from "./checker.js";
import { initCompare } from "./compare.js";
import { initAuth } from "./auth.js";
import { initDashboard } from "./dashboard.js";
import { initInfo } from "./info.js";
import { initSystem } from "./system.js";
import { initAdmin } from "./admin.js";

if (document.querySelector("[data-page='home']")) {
  initHome();
}
if (document.querySelector("[data-page='games']")) {
  initGames();
}
if (document.querySelector("[data-page='game-detail']")) {
  initGameDetail();
}
if (document.querySelector("[data-page='checker']")) {
  initChecker();
}
if (document.querySelector("[data-page='compare']")) {
  initCompare();
}
if (document.querySelector("[data-page^='auth-']")) {
  initAuth();
}
if (document.body.dataset.page === 'dashboard') {
  initDashboard();
}
if (document.querySelector("[data-page^='info-']")) {
  initInfo();
}
if (document.body.dataset.page === 'system') {
  initSystem();
}
if (document.body.dataset.page === 'admin') {
  initAdmin();
}

document.addEventListener("DOMContentLoaded", () => {
  initNavigation();
  initSearch();
  initFilters();
  initModals();
  initDropdowns();
  initTabs();
  initPasswordToggles();
  initPasswordStrength();
  initToasts();
  initFormValidation();
});