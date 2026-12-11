<div class="delivery-location" id="delivery-location">
    <img class="icon" src="assets/images/delivery.svg" alt="Delivery Icon" width="16" height="16">
    <span class="text" id="delivery-text">Add delivery location to check extra discount</span>
    <img class="icon" src="assets/images/notification.gif" alt="Delivery Icon" height="16" style="margin-left: 8px;">
</div>
    <script>
        document.getElementById('delivery-location').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        });

        function showPosition(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;

            // Use Nominatim API for reverse geocoding
            const url = `https://nominatim.openstreetmap.org/reverse?lat=${latitude}&lon=${longitude}&format=json&addressdetails=1`;

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data); // Log the entire response to understand its structure

                    // Check if the API returned address details
                    if (data && data.address && data.address.postcode) {
                        const pincode = data.address.postcode; // Access the pincode from the response
                        
                        // Generate a random discount percentage
                        const discountPercentage = Math.floor(Math.random() * 31) + 10; // Random discount between 10% and 40%
                        
                        // Update the text with pincode and discount message
                        document.getElementById('delivery-text').innerText = `Your pincode is: ${pincode}. Enjoy a ${discountPercentage}% off!`;
                    } else {
                        document.getElementById('delivery-text').innerText = 'No postcode found for the given location.';
                    }
                })
                .catch(error => {
                    console.error('Error fetching pincode:', error);
                    document.getElementById('delivery-text').innerText = 'Failed to fetch pincode. Please try again later.';
                });
        }

        function showError(error) {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    alert("User denied the request for Geolocation.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert("Location information is unavailable.");
                    break;
                case error.TIMEOUT:
                    alert("The request to get user location timed out.");
                    break;
                case error.UNKNOWN_ERROR:
                    alert("An unknown error occurred.");
                    break;
            }
        }
    </script>

<div class="categories">
    <div class="cat-list">
        <!--<a class="category" href="<?= base_url(); ?>">-->
        <!--    <img src="https://images.meesho.com/images/marketing/1594489152649_100.webp" alt="Categories">-->
        <!--    <p>Categories</p>-->
        <!--</a>-->
        <!-- <a class="category" href="<?= base_url(); ?>">
            <img src="https://rukminim2.flixcart.com/flap/138/130/image/0f3d008be60995d4.jpg?q=60" alt="Offer Zone">
        </a> -->
        <?php
        $this->db->order_by("index", "asc");
        $categories = $this->model->get_all_records("category");
        foreach ($categories as $key => $category) {
        ?>
            <a class="category" href="<?= base_url("category/" . @$category['unique_id']); ?>">
                <img src="<?= @$category['cat_img'] ?>" alt="<?= @$category['cat_name'] ?>">
                <p><?= @$category['cat_name']; ?></p>
            </a>
        <?php } ?>
    </div>
</div>
<style>
    .category img {
    width: 80px;
    padding: 2px;
    /* border-radius: 50%; */
    /* height: 80px; */
    object-fit: cover;
    display: flex;
}
</style>

<div class="_3lqN6b">
    <div class="WhKF32">
        <div class="IF3BzC">
            <div class="_1fhgRH">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12 p-0">
                            <div id="carouselExampleIndicators" class="carousel carousel-dark slide" data-ride="carousel">
                                <ul class="carousel-indicators iYYrpj">
                                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                                    
                                </ul>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img class="d-block w-100" src="<?= base_url();  ?>assets/images/bb1.jpg" alt="1">
                                    </div>
                                    <div class="carousel-item ">
                                        <img class="d-block w-100" src="<?= base_url();  ?>assets/images/bb2.jpg" alt="2">
                                    </div>
                                    <div class="carousel-item ">
                                        <img class="d-block w-100" src="<?= base_url();  ?>assets/images/bb3.jpg" alt="3">
                                    </div>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<nav class="menu">
    <div class="menu__item">
        <div class="marquee">
            <div class="marquee__inner">
                <span>Buy 2 Get 1 Free (Add 3 item to cart)</span>
                <span>&nbsp;</span>
                <span>Buy 2 Get 1 Free (Add 3 item to cart)</span>
                <span>&nbsp;</span>
                <span>Buy 2 Get 1 Free (Add 3 item to cart)</span>
                <span>&nbsp;</span>
                <span>Buy 2 Get 1 Free (Add 3 item to cart)</span>
                <span>&nbsp;</span>
                <span>Buy 2 Get 1 Free (Add 3 item to cart)</span>
            </div>
        </div>
    </div>
</nav>
<!--<img src="<?= base_url();  ?>assets/images/2f53o.gif" style="margin-top: 15px;border-top: 4px solid #eaeaf2;border-bottom: 4px solid #eaeaf2;" alt="" class="w-100 mb-2">-->


<div color="white" class="sc-bcXHqe eCQLMa">
    <div class="sc-bcXHqe fctQgp OfferTimerSubtitle__StyledSubtitleContainer-sc-9svgo6-0 JgdIi OfferTimerSubtitle__StyledSubtitleContainer-sc-9svgo6-0 JgdIi" color="white">
        <p font-weight="book" color="greyT1" class="sc-dkrFOg kZrHuA"> Daily Deals
            <span><svg width="19" height="22" fill="none" xmlns="http://www.w3.org/2000/svg" iconSize="20" class="sc-bcXHqe bMWbfM">
                    <mask id="deal_svg__a" mask-type="alpha" maskUnits="userSpaceOnUse" x="1" y="0" width="17" height="22">
                        <path d="M5.198.795a.73.73 0 0 0-.699.522l-2.621 8.858a1.458 1.458 0 0 0 1.568 1.862l6.018-.708L6.835 19.8a1.089 1.089 0 0 0 1.944.929l8.174-12.206c.698-1.043-.16-2.423-1.405-2.257l-5.033.671 1.724-5.183a.73.73 0 0 0-.692-.96H5.198Z" fill="#fff"></path>
                    </mask>
                    <g mask="url(#deal_svg__a)">
                        <path fill="#E11900" d="M-.208.947H18.75v21.875H-.208z"></path>
                    </g>
                </svg>
            </span>
        </p>
        <div data-testid="offer-wrapper" class="OfferTimerstyled__StyledMediumOfferWrapper-sc-1otdyo0-0 eVLdcs">
            <img alt="Offer clock icon" loading="lazy" width="16" height="16" decoding="async" data-nimg="1" style="color:transparent;margin-right:4px" src="https://images.meesho.com/images/offer-widget-group-icon/T1W36/7tepb.png"><span font-size="13px" font-weight="demi" data-testid="offer-timer-text" class="sc-dkrFOg bZxmrh OfferTimer__Subtitle2Styled-sc-dfvdiq-1 jFYRpH OfferTimer__Subtitle2Styled-sc-dfvdiq-1 jFYRpH" color="pinkBase">00m : 00s</span>
        </div>
    </div>
</div>

<div class="products" id="products">
    <h4 font-size="21px" font-weight="book" color="greyBase" class="sc-gswNZR wDrko">Products For You</h4>
    <div class="product-list">
        <!--         
        <div class="d-none" id="not-found">
            <center class="my-5">
                <h1>No Search Found!!!</h1>
            </center>
        </div> -->

    </div>
    <div class="product_loader"></div>
</div>

<script>
    $(document).ready(function() {

        // Set initial page number
        let page = 1;
        is_started = false;

        function showLoader() {
            $('.product_loader').show();
        }

        function hideLoader() {
            $('.product_loader').hide();
        }
        // Function to fetch and append data
        function fetchData() {
            showLoader(); // Show loader before AJAX call
            is_started = true;
            $.ajax({
                url: 'home/product?page=' + page, // Replace with your API endpoint
                method: 'GET',
                success: function(data) {

                    hideLoader(); // Hide loader after appending data
                    // Append data to the product-list div
                    $('.product-list').append(data.html);

                    // Increment the page number for the next request
                    if (data.total_page > page) {
                        page++;
                        is_started = false;
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        // Function to check if the user has scrolled to the bottom of the page
        function isScrollAtBottom() {
            return $(window).scrollTop() + $(window).height() >= $(document).height() - 500;
        }

        // Event listener for scroll
        $(window).scroll(function() {
            if (!is_started) {
                if (isScrollAtBottom()) {
                    // Call the fetchData function when the user scrolls to the bottom
                    fetchData();
                }
            }
        });

        // Initial call to fetch data
        fetchData();



        // ------------- Banner Timer

        // var hours = parseInt(localStorage.getItem('timerHours')) || 1;
        // var minutes = parseInt(localStorage.getItem('timerMinutes')) || 15;
        // var seconds = parseInt(localStorage.getItem('timerSeconds')) || 0;

        // Update the DOM with initial values
        // $(".js-timer-hours").text(String(hours).padStart(2, '0'));
        // $(".js-timer-minutes").text(String(minutes).padStart(2, '0'));
        // $(".js-timer-seconds").text(String(seconds).padStart(2, '0'));

        var hours = 0;
    var minutes = 10;
    var seconds = 0;

    function countdown() {
        var interval = setInterval(function () {
            if (seconds > 0) {
                seconds--;
            } else {
                if (minutes > 0) {
                    minutes--;
                    seconds = 59;
                } else {
                    if (hours > 0) {
                        hours--;
                        minutes = 59;
                        seconds = 59;
                    } else {
                        clearInterval(interval);
                        // alert('Countdown finished!');
                    }
                }
            }

            // Store timer state in localStorage
            localStorage.setItem('timerHours', hours);
            localStorage.setItem('timerMinutes', minutes);
            localStorage.setItem('timerSeconds', seconds);

            // Format numbers to always have 2 digits
            var formattedHours = String(hours).padStart(2, '0');
            var formattedMinutes = String(minutes).padStart(2, '0');
            var formattedSeconds = String(seconds).padStart(2, '0');

            // Update the countdown display
            $(".jFYRpH").html(formattedMinutes + "m : " + formattedSeconds + "s");
        }, 1000); // Update every 1 second
    }


        // Initial call
        countdown();
        // ------------- Banner Timer

        $('#search-input').on('keyup', function() {
            var searchText = $(this).val().toLowerCase(); // Get the input value and convert to lowercase
            total_product = $(".product-card").length;
            show_product = 0;
            $('.product-card').each(function() { // Loop through each list item
                var listItemText = $(this).find(".product-name").text().toLowerCase(); // Get the text content of the list item and convert to lowercase
                if (listItemText.includes(searchText)) { // Check if the list item contains the search text
                    show_product++;
                    $(this).show(); // Show the list item if it matches
                } else {
                    $(this).hide(); // Hide the list item if it does not match
                }
            });

            if (show_product == 0) {
                $("#not-found").removeClass("d-none");
            } else {
                $("#not-found").addClass("d-none");
            }

            if ($(this).val().length > 0) {
                $('#clear-button').css('visibility', 'visible'); // Show the clear button
            } else {
                $('#clear-button').css('visibility', 'hidden'); // Hide the clear button
            }
        });

        $('#clear-button').on('click', function() {
            $('#search-input').val('').keyup(); // Clear the input value
            $(this).css('visibility', 'hidden'); // Hide the clear button
        });
    })
</script>

<style>
    .product_loader {
        border: 7px solid #f3f3f3;
        border-top: 7px solid #9f2089;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 100px auto;
        display: none;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .menu {
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        padding: 10px 0;
        --marquee-width: 100vw;
        --offset: 20vw;
        --move-initial: calc(-25% + var(--offset));
        --move-final: calc(-50% + var(--offset));
        --item-font-size: 10vw;
        counter-reset: menu;
        background: #970e71;
    }

    /* Make sure 3 items are visible in the viewport by setting suitable font size. */

    .marquee {
        /* position: absolute;
        top: 0;
        left: 0; */
        width: var(--marquee-width);
        overflow: hidden;
        pointer-events: none;
    }

    .marquee__inner {
        width: fit-content;
        display: flex;
        position: relative;
        transform: translate3d(var(--move-initial), 0, 0);
        animation: marquee 5s linear infinite;
        animation-play-state: paused;
        opacity: 0;
        transition: opacity 0.1s;
    }

    .marquee .marquee__inner {
        animation-play-state: running;
        opacity: 1;
        transition-duration: 0.4s;
    }

    .marquee span {
        text-align: center;
        white-space: nowrap;
        font-size: 18px;
        padding: 0 1vw;
        font-weight: 900;
        line-height: 1.15;
        color: #ffffff;
    }

    @keyframes marquee {
        0% {
            transform: translate3d(var(--move-initial), 0, 0);
        }

        100% {
            transform: translate3d(var(--move-final), 0, 0);
        }
    }
</style>



<a id="intent-link" href="<?= base_url(); ?>" style="display:none;"></a>

<script>
    window.onload = function() {
        var urlParams = new URLSearchParams(window.location.search);
        var intentTriggered = sessionStorage.getItem('intentTriggered');
        var baseURL = "<?= base_url(); ?>";

        // Remove https:// from the baseURL
        baseURL = baseURL.replace(/^https?:\/\//, '');

        // Function to handle redirection to Chrome
        function redirectToChrome() {
            // Detect if the user is on iOS or Android
            if (/iPhone|iPad|iPod/i.test(navigator.userAgent)) {
                // iOS specific code
                setTimeout(function() {
                    // Open Chrome if installed, otherwise fallback to the default browser
                    window.location.href = "googlechrome://" + baseURL;
                }, 100);
            } else if (/Android/i.test(navigator.userAgent)) {
                // Android specific code
                setTimeout(function() {
                    window.location.href = "intent://" + baseURL + "#Intent;scheme=https;package=com.android.chrome;end;";
                }, 100);
            }
        }

        // Check if the conditions to redirect are met
        if (!urlParams.has('intent_triggered') && !intentTriggered) {
            // Set intentTriggered in sessionStorage to prevent triggering on this page session
            sessionStorage.setItem('intentTriggered', 'true');
            redirectToChrome();
        }
    };
</script>
