jQuery(document).ready(function ($) {
  let lastResponse = null; // cache
  let lastQuery = ""; // keep last query

  $(document).on("keyup", ".cajax-search-form .live-search", function () {
    let query = $(this).val().trim();
    let resultsContainer = $(this)
      .closest(".cajax-search-form")
      .find(".search-results");

    let resetBtn = $(this).closest(".cajax-search-form").find(".reset-search"); // get reset button

    // reset button
    if (query.length > 0) {
      resetBtn.show(); // show reset button if input has text
    }
    if (query.length == 0) {
      resetBtn.hide(); // hide reset button if input is empty
    }
    // reset on click
    resetBtn.click(function () {
      resultsContainer.empty();
      lastResponse = null;
      lastQuery = "";
      $(this).hide();
      $(this).siblings(".live-search").val("").focus();
    });

    // reset if <2 chars
    if (query.length < 2) {
      resultsContainer.empty();
      lastResponse = null;
      lastQuery = "";
      return;
    }

    // if >=3 and we already have cached response for same query → show immediately
    if (query.length >= 3 && lastResponse && lastQuery === query) {
      renderResults(resultsContainer, lastResponse);
      return;
    }

    // otherwise fetch from server
    $.ajax({
      url: cajax_params.ajax_url,
      type: "POST",
      dataType: "json",
      data: {
        action: "cajax_live_search",
        query: query,
      },
      success: function (response) {
        lastResponse = response; // cache last response
        lastQuery = query;

        // only show if query >= 3
        if (query.length >= 3) {
          renderResults(resultsContainer, response);
        } else {
          resultsContainer.empty(); // still clear if <3
        }
      },
    });
  });

  // reusable render function
  function renderResults(container, response) {
    container.empty();

    if (response && response.length) {
      let wrapper = $('<div class="search-results-wrapper"></div>');
      let list = $('<div class="results-list"></div>');

      response.forEach((item) => {
        let thumb = item.thumb ? `<img src="${item.thumb}" class="thumb">` : "";
        let html = `
          <a href="${item.url}" class="search-item">
            ${thumb}
            <span class="title">${item.title}</span>
          </a>`;
        list.append(html);
      });

      wrapper.append(list);
      container.append(wrapper);
    } else {
      console.log("No results found.");
      // container.html("<p>No results found.</p>");
    }
  }
});
