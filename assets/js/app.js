const BASE_URL = "/employee-mgmt/";


async function loadPage(page = 'dashboard') {

    const response = await fetch(
        BASE_URL + 'route.php?page=' + page
    );

    const html = await response.text();

    document.getElementById('app').innerHTML = html;

    history.pushState(
        {},
        '',
        BASE_URL + page
    );
    console.log(page+'page name');

    if (page == 'login') {
        console.log('inside the login condition');
        loadScript('login.js');
    }
}
function loadScript(scriptName) {
    let oldScript = document.getElementById('page-script');
    if (oldScript) {
        oldScript.remove();
    }
    let script = document.createElement('script');
    script.src = BASE_URL + 'assets/js/' + scriptName;
    script.id = 'page-script';
    document.body.appendChild(script);
}
document.addEventListener('click', function (e) {

    if (e.target.classList.contains('nav-link')) {

        e.preventDefault();

        let page = e.target.getAttribute('data-page');

        loadPage(page);
    }
});

window.addEventListener('load', () => {

    let currentPage = window.location.pathname
        .replace(BASE_URL, '');

    if (currentPage == '') {
        currentPage = 'login';
    }

    loadPage(currentPage);
});