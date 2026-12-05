<div class="b-head">
       <div class="b-head__b-logo">
            <a href=""><img class="b-head__logo" src="assets/img/logo/asfLogo.png" alt="Always Sunny Forecast Logo"/></a>																																																																																			
        </div>
        {if $displayLogoutButton}
        <div class="b-head__b-logout">
            <div id="user-name">{$userName|escape}</div>
            <form method="post" id="logOutForm">
                <span><input type="submit" value="Logout" name="submit" id="logout-button"></span>
            </form>        
        </div>
        {/if}
</div>
