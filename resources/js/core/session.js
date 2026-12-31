// ==================================================
//  SESIÓN CENTRALIZADA
// ==================================================
window.DEBUG = false;
const SESSION_KEY = "sessionUser";
const BROWSER_KEY = "browserSession";
const LOGIN_PAGE = "login.html";
const DASHBOARD_PAGE = "dashboard.html";

function clearSession() {
  localStorage.removeItem(SESSION_KEY);
  sessionStorage.removeItem(BROWSER_KEY);
}

function getSession() {
  const raw = localStorage.getItem(SESSION_KEY);
  const browser = sessionStorage.getItem(BROWSER_KEY);

  if (!raw || !browser) return null;

  const session = JSON.parse(raw);

  if (Date.now() > session.expiresAt) {
    clearSession();
    return null;
  }

  return session;
}

function saveSession(user) {
  localStorage.setItem(
    SESSION_KEY,
    JSON.stringify({
      ...user,
      expiresAt: Date.now() + 60 * 60 * 1000
    })
  );

  sessionStorage.setItem(BROWSER_KEY, "active");
}

function protectPage() {
  const page = location.pathname.split("/").pop();
  saveSession();
  const session = getSession();

  console.log(session);

  if (!session && page !== LOGIN_PAGE) {
    location.href = LOGIN_PAGE;
  }

  if (session && page === LOGIN_PAGE) {
    location.href = DASHBOARD_PAGE;
  }

  return session;
}
// ==================================================
//  INICIALIZAR SESIÓN
// ==================================================
const session = protectPage();

// ==================================================
//  USUARIO EN BARRA SUPERIOR
// ==================================================
if (session && document.getElementById("userName")) {
  document.getElementById("userName").innerText = session.name;
}

// ==================================================
//  RENOVAR SESIÓN POR ACTIVIDAD
// ==================================================
const ACTIVITY_EVENTS = ["click", "keydown", "mousemove", "scroll"];

ACTIVITY_EVENTS.forEach(event => {
  document.addEventListener(event, () => {
    const session = getSession();
	if (!session) return;

	session.expiresAt = Date.now() + 60 * 60 * 1000;
	localStorage.setItem(SESSION_KEY, JSON.stringify(session));
  });
});
