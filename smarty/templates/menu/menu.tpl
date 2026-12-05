<div id="b-menu-bottom">
    <input class="b-head__menu-button menu-icon" type="checkbox" id="menu-icon" name="menu-icon"/ aria-label="menu-icon">
    <label for="menu-icon"></label>
    <div class="b-menu-bottom__button"> </div>
</div>

<div id="b-nav" class="b-nav-overlay">
    <nav itemscope itemtype="http://schema.org/SiteNavigationElement">
        <div class="b-nav-overlay__content">
            {foreach from=$menuItems key=menuUrl item=menuItemName}
                <a itemprop="url" href="{$menuUrl}"><div class="b-nav-link">{$menuItemName}</div></a>
            {/foreach} 
        </div>
    </nav>
</div>
            
{assign var="linkNumber" value=0}
<div id="b-menu">
    <div class="b-menu__menu-items">
        <ul class="menu-items">
            {foreach from=$scrollItems key=menuUrl item=scrollItemName}
                {assign var="linkNumber" value=$linkNumber+1}
                <li><a  class="menu-link menu-link-{$linkNumber}" data-link-index="{$linkNumber}" href="#b-content-{$linkNumber}" aria-label="Link to the page {$scrollItemName}"></a></li>
            {/foreach} 
        </ul>
        {literal}
            <script type="text/javascript">
                var linkNumber = "{/literal}{$linkNumber}{literal}";
            </script>
        {/literal}
    </div>
</div>