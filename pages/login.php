<div class="login-box">

    <h2>Login</h2>

    <form id="loginForm">

        <input type="email" name="email" placeholder="Email">

        <input type="password" name="password" placeholder="Password">

        <button type="submit">Login</button>

    </form>

    <div id="loginMsg"></div>

</div>

<script>

document.getElementById('loginForm').addEventListener('submit', async function(e){

    e.preventDefault();

    let formData = new FormData(this);

    const response = await fetch('ajax/login.php', {
        method:'POST',
        body:formData
    });

    const result = await response.text();

    if(result == 'success') {

        loadPage('dashboard');

    } else {

        document.getElementById('loginMsg').innerHTML = result;
    }
});

</script>