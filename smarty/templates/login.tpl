<div class="content-title">
    <h1>Login</h1>
</div>

<div class="b-content">
    <div id="b-content__b-login">
        {if isset($notification)}
            <div style="width: 100%; background-color: #374785; color: white; text-align: center">{$notification}</div>
        {/if}
        <div id="login-form">
            <form method="post" id="loginForm" enctype="multipart/form-data">
                <ul>
                    <li class="b-login-form">
                        <label for="login">Input Your Login</label><br/>
                        <input type="text" name="login" id="login" class="login-form__input"><br/>
                    </li>
                    <li class="b-login-form">
                        <label for="password">Input Your Password</label><br/>
                        <input type="password" name="password" id="password" class="login-form__input"><br/>
                    </li>
                    <span><input type="submit" value="LogIn" name="submit" class="login-form-button-send"></span>
                </ul>
            </form>
        </div> 
    </div>
</div>

