(function () {
  var PERIOD_MS = 24000;
  var KEY = "kelim_global_orbit_start";

  try {
    var startRaw = localStorage.getItem(KEY);
    var start = startRaw ? parseInt(startRaw, 10) : 0;

    if (!start || Number.isNaN(start) || start <= 0) {
      start = Date.now();
      localStorage.setItem(KEY, String(start));
    }

    var elapsed = (Date.now() - start) % PERIOD_MS;
    var delaySeconds = -(elapsed / 1000);
    document.documentElement.style.setProperty("--global-orbit-delay", delaySeconds + "s");
  } catch (e) {
    document.documentElement.style.setProperty("--global-orbit-delay", "0s");
  }
})();
