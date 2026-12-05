
  var citySearchBoxes;
  window.addEventListener('load', function () {

    if (typeof citySearchBoxes == "undefined") {
      citySearchBoxes = [];
    }

    let searchParams = new URLSearchParams(location.search);
    let lastSearch = searchParams.has('q') ? searchParams.get('q') : null;

    let citySearchBoxObject = citySearchBoxes.push(new aria.GridCombobox(
    document.getElementById('city-search-input'),
    document.getElementById('city-search-results'),
    document.getElementById('city-search-button')
    )) - 1;

    citySearchBoxes[citySearchBoxObject].input.type = 'search';

    citySearchBoxes[citySearchBoxObject].cityCode = "";
    citySearchBoxes[citySearchBoxObject].searchForTitle = "Search For City";      
  });
