<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- ... (your existing head content) ... -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->
    </head>
    <style>
        body {
            font-family: "poppins", sans-serif;
        }

        .click {
            display: none;
            /* background-image: url(https://img.lovepik.com/free-png/20210919/lovepik-golden-light-effect-poster-background-elements-png-image_400815479_wh1200.png); */
            height: 450px;
            border: 1px solid rgba(128, 128, 128, 0.342);
            border-radius: 10px;
            width: 50%;
            background-color: white;
            margin: 55px auto;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2),
                0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        .up {
            color: rgb(100, 110, 107);
            padding: 0.5rem;
            border-radius: 5px;
            border: 1px solid rgba(197, 197, 156, 0);
            text-align: center;
            font-size: 21px;
            margin: 15px auto;
            width: 70%;
        }
        #star {
            background-color: rgba(226, 141, 43, 0.288);
            border: 1px solid rgba(0, 0, 0, 0.199);
            border-radius: 5px;
            height: 40px;
            width: 40px;
        }
    </style>

    <body>
        <button type="button" class="btn btn-primary" id="name">gaurav</button>
        <div id="" class="click" style="padding: 0.7rem">
            <button id="star">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div
                id="carouselExampleAutoplaying"
                class="carousel slide"
                data-bs-ride="carousel"
            >
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <h2 class="up">Server is working on your request</h2>
                        <div class="gif">
                            <img
                                style="
                                    height: 15rem;
                                    position: relative;
                                    left: 170px;
                                "
                                src="https://media1.giphy.com/media/3o7btQ0NH6Kl8CxCfK/giphy.gif?cid=6c09b952v30fwzmsv1yy5az6nkb73r8d8rnmcj0epze4h9nd&ep=v1_internal_gif_by_id&rid=giphy.gif&ct=g"
                                alt=""
                            />
                        </div>
                    </div>
                    <div class="carousel-item">
                        <h2 class="up">Your request is Processing in Queue</h2>
                        <div class="gif">
                            <img
                                style="
                                    height: 15rem;
                                    position: relative;
                                    left: 210px;
                                "
                                src="https://media.tenor.com/q-zZSTX6jSIAAAAC/mail-download.gif"
                                alt=""
                            />
                        </div>
                    </div>
                    `
                    <div class="carousel-item">
                        <h2 class="up">Till than you can continue your work</h2>
                        <div class="gif">
                            <img
                                style="
                                    height: 15rem;
                                    position: relative;
                                    left: 180px;
                                    top: 30px;
                                "
                                src="https://user-images.githubusercontent.com/69011963/137184767-79a13ec7-1bb3-4341-a6da-3a149c9c159a.gif"
                                alt=""
                            />
                        </div>
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselExampleAutoplaying"
                    data-bs-slide="prev"
                >
                    <span
                        class="carousel-control-prev-icon"
                        aria-hidden="true"
                    ></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselExampleAutoplaying"
                    data-bs-slide="next"
                >
                    <span
                        class="carousel-control-next-icon"
                        aria-hidden="true"
                    ></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <script>
            let click = document.querySelector(".click");
            let star = document.querySelector("#star");

            document.querySelector("#name").addEventListener("click", () => {
                click.style.display = "block";

                // Use SweetAlert for the "tada" effect

                console.log("hello");
                star.addEventListener("click", () => {
                    click.style.display = "none";
                });
            });
        </script>
        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script> -->
    </body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://kit.fontawesome.com/d31220f8d2.js" crossorigin="anonymous"></script>
</html>
