<!DOCTYPE html>
<html lang="en">
    <head>
        <title>{$title}</title>
        <meta name="google-site-verification" content="-x4mip8a8Xl07WrhUqaJUWvy_nl2lglGAdaulQdx66o" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="language" content="english" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="copyright" content="Martial Arts Club Tornado Taekwondo Inc. Stoney Creek Ontario">
        <meta name="description" content="{$description}"/> 
        <meta name="keywords" content="{$keywords}">
        <meta name ="revisit-after" content="{$revisit}">
        <meta name="robots" content="noodp, noydir" />
        <link rel="stylesheet" href="assets/css/style.min-1.1.css" type="text/css" media="screen">
        <link rel="canonical" href="{$canonical}"/>
        {if isset($thumbnail)}
            <meta name="thumbnail" content="{$thumbnail}" />
        {/if}
        <link rel="icon" href="favicon.png" type="image/png">
        <script src="assets/js/jquery-3.5.1.min.js" defer></script>
        {if isset($css)}
            {foreach from=$css item=css_item}
                <link rel="stylesheet" href="{$css_item}" type="text/css" media="screen">
            {/foreach}
        {/if}
        {if isset($js)}
            {foreach from=$js item=js_item}
                <script src="{$js_item}" defer></script>
            {/foreach}
        {/if}
        {if isset($schema)}
            {foreach from=$schema item=schema_item}
                <script type="application/ld+json">{$schema_item}</script>                
            {/foreach}
        {/if}
        {if isset($openGraph)}
            <meta property="og:title" content="{$openGraph.title}"/>
            <meta property="og:description" content="{$openGraph.description}"/>
            <meta property="og:image" content="{$openGraph.image}"/>
            <meta property="og:url" content= "{$openGraph.url}" />
            <meta property="og:type" content= "{$openGraph.type}" />
            <meta property="fb:app_id" content= "{$openGraph.app_id}" />
        {/if}
    </head>
    
    <body>
        <div class="page-content">
            {include "`$root`/smarty/templates/header/header.tpl"}
            {$content}
            {include "`$root`/smarty/templates/footer/footer.tpl"}            
        </div>
    </body>
</html>
