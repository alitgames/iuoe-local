<div class="b-content">
<span></span>
    <div class="b-content__b-txt" id="b-search-box">
        <div class="b-txt b-search">
            <div id="city-search-combobox" class="city-search-combobox">
                <label id="city-search-label" for="city-search-input">Search For City</label>
                <input type="search" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-autocomplete="list" aria-controls="city-search-results" id="city-search-input" placeholder="Search For City" aria-activedescendant="">
                <div aria-labelledby="city-search-label" class="city-search-results hidden" id="city-search-results"></div>
            </div>
        </div>
    </div>

    <div class="content-title">
        {if $welcomMessage}
            <h2>{$welcomMessage|escape}</h2>
            <p>{$locationMessage|escape}</p>
        {else}
            <h2>{$locationMessage|escape}</h2>
        {/if}
    </div>

    {if !empty($currentForecastContent)}
        {assign var="icon" value="https:"|cat:$currentForecastContent['Icon']}
        <div class="b-content" id="b-content-current">
            <h2 class="b-content-h2">Today</h2>
            <div class="b-content-image" id="b-content-home-current">
                <div class="b-content__b-img">
                    <img class="b-content__img" src="{$icon|escape}" alt="" width="64" height="64">
                </div>
                <div class="b-txt">
                    <p class="txt-center">{$currentForecastContent['Temperature']}</p>
                    <p>Feels Like: {$currentForecastContent['Feels Like']}</p>
                </div>
            </div>
            <div class="b-content__b-txt">
                <div class="b-txt">
                    <p>{$currentForecastContent['Condition']|escape}</p>
                    <p>Humidity: {$currentForecastContent['Humidity']}</p>
                    <p>Wind: {$currentForecastContent['Wind']|escape}</p>
                </div>
                <p>Updated: {$currentForecastContent['Updated']|escape}</p>
            </div>
        </div>
    {/if}

    {if !empty($forecastContent)}
        <div class="b-content">
            <h2 class="b-content-h2">Forecast</h2>
            {foreach from=$forecastContent item=dayData}
                {assign var="icon" value="https:"|cat:$dayData['Icon']}
                <div class="b-content b-content-forecast">
                    <div class="b-content__b-txt">
                        <p>{$dayData['Date']|date_format:"%A"}</p>
                        <p>{$dayData['Date']|date_format:"%b %d, %Y"}</p>
                    </div>
                    <div class="b-content-image">
                        <div class="b-content__b-img">
                            <img class="b-content__img" src="{$icon|escape}" alt="" width="64" height="64">
                        </div>
                        <p class="txt-center">{$dayData['Temperature']}</p>
                    </div>
                    <div class="b-txt">
                        <p>{$dayData['Condition']|escape}</p>
                        <p>Humidity: {$dayData['Humidity']}</p>
                        <p>Wind: {$dayData['Wind']|escape}</p>
                    </div>
                </div>
            {/foreach}
        </div>
    {/if}

    {if $displayUpdateButton}
        <button type="button" onclick="window.location.reload()" id="update-button">Update</button>
    {/if}
</div>
