<form id="loginForm">
    <fieldset>
        <legend> Login Information </legend>
        <div class="fields">
            <div class="field">
                <label for="email"> Email: </label>
                <input type="email" id="email" name="email" placeholder="Enter the Email" required>
                <span class="error" data-error="email"></span>
            </div>
            <div class="field">
                <label for="password"> Password: </label>
                <input type="password" id="password" name="password" placeholder="Enter the Password" required>
            </div>
        </div>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Login">
    <input type="reset">
</form>
<p> New here? <a href="index.php?page=signup"> Create an account </a> </p>
<p> <a href="index.php?page=forgot-password"> Forgot your password? </a> </p>
