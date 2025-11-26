var inputFoucs = document.querySelector(".foucs-input");
var searchResultsDiv = $("#searchResults");

$("#searchInput").on("input", function () {
  var inputValue = $(this).val().trim(); // Get the input value

  if (inputValue === "") {
    inputFoucs.classList.remove("foucs-input-foucs");
    inputFoucs.classList.add("foucs-input");
    $(".dropdown").hide();
    $(".line-xd").hide();
    $("#searchResults").empty(); // Clear the search results
    return; // Exit the event handler if input is empty
  }

  $.ajax({
    url: "backend/ajax.php", // URL to the server-side script
    type: "POST", // HTTP method (POST or GET)
    data: { inputValue: inputValue }, // Data to be sent to the server
    success: function (response) {
      // Handle successful response
      if (response.trim() === "[]") {
        // If response is empty, revert the search bar to normal state
        inputFoucs.classList.remove("foucs-input-foucs");
        inputFoucs.classList.add("foucs-input");
        $(".dropdown").hide();
        $(".line-xd").hide();
        $("#searchResults").empty(); // Clear the search results
      } else {
        // If there are results, display them
        var items = JSON.parse(response); // Parse JSON response
        searchResultsDiv.empty(); // Clear previous search results

        // Loop through items and varruct HTML elements
        items.forEach(function (item) {
          var listItem = $("<div class='dropdown-item'>")
            .text(item)
            .click(function () {
              // Update search input value
              $("#searchInput").val(item);
              // Submit the form
              $(".form").submit();
              // Log the clicked item
              console.log(item);
            });
          searchResultsDiv.append(listItem); // Append the div to the search results
        });
        $(".line-xd").show();
        $(".dropdown").show();
        inputFoucs.classList.add("foucs-input-foucs");
        inputFoucs.classList.remove("foucs-input");
      }
    },
    error: function (xhr) {
      // Handle error
      console.error(xhr.statusText);
    },
  });
});

$(".form").submit(function (event) {
  event.preventDefault(); // Prevent the default form submission behavior

  var searchInputValue = $("#searchInput").val().trim(); // Get the search input value

  if (searchInputValue !== "") {
    window.location.href =
      "aftersearch.php?search=" + encodeURIComponent(searchInputValue); // Redirect the user to "aftersearch.php" with the search text in the query string
  }
});

$(document).on("click", function (event) {
  if (
    !$(event.target).closest("#searchInput").length &&
    !$(event.target).closest("#searchResults").length
  ) {
    inputFoucs.classList.remove("foucs-input-foucs");
    inputFoucs.classList.add("foucs-input");
    $(".line-xd").hide();
    $(".dropdown").hide();
  }
});

$("#searchInput").on("click", function () {
  if (searchResultsDiv.children().length !== 0) {
    inputFoucs.classList.add("foucs-input-foucs");
    inputFoucs.classList.remove("foucs-input");
    $(".line-xd").show();
    $(".dropdown").show();
  }
});

(function () {
  "use strict";

  var canvas,
    ctx,
    mousePos,
    points = [],
    maxDist = 200,
    colour = "0, 0, 0";

  function init() {
    //Add on load scripts
    canvas = document.getElementById("canvas");
    ctx = canvas.getContext("2d");
    canvas.addEventListener("mousemove", function (evt) {
      mousePos = getMousePos(canvas, evt);
    });
    resizeCanvas();
    generatePoints(80);
    pointFun();
    setInterval(pointFun, 16);
    window.addEventListener("resize", resizeCanvas, false);
  }
  //Particle varructor
  function point() {
    this.x = Math.random() * (canvas.width + maxDist) - maxDist / 2;
    this.y = Math.random() * (canvas.height + maxDist) - maxDist / 2;
    this.vx = Math.random() * 1 - 0.5;
    this.vy = Math.random() * 1 - 0.5;
    this.dia = Math.random() * 1 + 2;
    points.push(this);
  }
  //Point generator
  function generatePoints(amount) {
    var temp;
    for (var i = 0; i < amount; i++) {
      temp = new point();
    }
  }
  //Point drawer
  function draw(obj) {
    ctx.beginPath();
    ctx.fillStyle = "rgb(" + colour + ")";
    if (obj.dia) {
      ctx.arc(obj.x, obj.y, obj.dia, 0, 2 * Math.PI);
    } else {
      ctx.arc(obj.x, obj.y, 2, 0, 2 * Math.PI);
    }
    ctx.closePath();
    ctx.fill();
    //ctx.stroke();
  }
  //Updates point position values
  function update(obj) {
    obj.x += obj.vx;
    obj.y += obj.vy;
    if (obj.x > canvas.width + maxDist / 2) {
      obj.x = -(maxDist / 2);
    } else if (obj.xpos < -(maxDist / 2)) {
      obj.x = canvas.width + maxDist / 2;
    }
    if (obj.y > canvas.height + maxDist / 2) {
      obj.y = -(maxDist / 2);
    } else if (obj.y < -(maxDist / 2)) {
      obj.y = canvas.height + maxDist / 2;
    }
  }
  //
  function pointFun() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    if (mousePos) {
      collision(mousePos, maxDist * 2);
      draw(mousePos);
    }
    for (var i = 0; i < points.length; i++) {
      collision(points[i], maxDist);
      draw(points[i]);
      update(points[i]);
    }
  }

  function collision(obj, dist) {
    var temp;
    for (var i = 0; i < points.length; i++) {
      //Don't interact with self
      if (obj !== points[i]) {
        temp = Math.sqrt(
          Math.pow(obj.x - points[i].x, 2) + Math.pow(obj.y - points[i].y, 2)
        );
        if (temp < dist) {
          ctx.beginPath();
          ctx.moveTo(obj.x, obj.y);
          ctx.strokeStyle =
            "rgba(" +
            colour +
            "," +
            0.8 * Math.pow((dist - temp) / dist, 5) +
            ")";
          ctx.moveTo(obj.x, obj.y);
          ctx.lineTo(points[i].x, points[i].y);
          ctx.closePath();
          ctx.stroke();
        }
      }
    }
  }

  function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    pointFun();
  }

  function getMousePos(cvs, evt1) {
    var rect = cvs.getBoundingClientRect();
    return {
      x: evt1.clientX - rect.left,
      y: evt1.clientY - rect.top,
    };
  }

  //Execute when DOM has loaded
  document.addEventListener("DOMContentLoaded", init, false);
})();

$(".toggle-switch").on("click", function () {
  var ar = $(".artext");
  var en = $(".entext");
  var star = $(".star-fav");
  var isChecked = $(".language-checkbox").prop("checked");

  ar.slideToggle(300);
  en.slideToggle(300);
  star.toggleClass("star-fav-toggle", !isChecked);

  $(".language-checkbox").prop("checked", !isChecked);
  console.log(!isChecked);
});

$(document).ready(function() {
  $(".star-fav").on("click", function() {
    var $this = $(this); // Reference to the clicked element
    var dataId = $this.data("id"); // Retrieve the data-id attribute
    var isFavorite = $this.hasClass("fa-solid"); // Check if it's already a favorite
    var action = isFavorite ? "remove" : "add"; // Determine action based on current state

    $.ajax({
      url: "backend/add_to_favorites.php", // PHP script to handle the request
      type: "POST",
      data: {
        post_id: dataId,
        action: action,
      },
      success: function(response) {
        $this.toggleClass("fa-solid"); // Toggle the favorite icon
      },
      error: function(xhr, status, error) {
        console.error("Error:", status, error);
      },
    });
  });
});


