<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
    <link rel="stylesheet" href="./Css/main.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="./Css/main-moblie.css?v=<?php echo time() ?>">
    <title>Home</title>
</head>

<body>
    <div class="header">
        <div class="content">
            <div class="box-menu-mobile">
                <button>
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
            <nav class="box-menu">
                <ul class="all-list-menu">
                    <li>
                        <a href="./?act=/" class="hover-a">Home</a>

                    </li>
                    <li class="padding-list-menu">
                        <a href="./?act=shop" class="hover-a">Shop</a>

                    </li>
                    <li class="padding-list-menu">
                        <a href="./?act=about" class="hover-a">About Us</a>

                    </li>
                </ul>
            </nav>
            <div class="box-logo">
                <div class="logo">
                    <a href="./?act=/">
                        <img src="./uploads/newbg.png" alt="">
                    </a>
                </div>
            </div>
            <div class="box-icon">
                <a href=""></a>
                <?php if (isset($_SESSION['user'])) { ?>
                    <?= $_SESSION['user_name'];  ?>
                    <a class="nav-link" onclick="return confirm('Ban co muon dang xuat?')" href="<?= BASE_URL . '?act=logout' ?>"><i class="fas fa-sign-out-alt"></i></a>
                <?php } else { ?>

                    <a href="<?= BASE_URL . '?act=login' ?>" class="box-user">
                        <i class="fa-regular fa-user user"></i>
                    </a>
                <?php } ?>
                
                <a href="<?= BASE_URL . '?act=gio-hang' ?>" class="box-cart">
                    <i class="fa-solid fa-cart-shopping cart"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="banner">
        <img id="pic" src="uploads/slider-4.jpg" alt="">
        <div class="in-content">
            <div class="tran-box">
                <div class="title">Design for life</div>
                <div class="text-title">Say hello to our brand new arrivals.</div>
                <div class="all-button">
                    <a href="<?= BASE_URL . '?act=shop' ?>">
                        <button>Shop all new in</button></a>
                </div>
            </div>
            <button id="left" onclick="ret()"><i class="fa-solid fa-arrow-left"></i></button>
            <button id="right" onclick="next()"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <div id="list">
            <ul>
                <li><button onclick="indexNumber(0)"></button></li>
                <li><button onclick="indexNumber(1)"></button></li>
                <li><button onclick="indexNumber(2)"></button></li>
            </ul>
        </div>
    </div>
    <div class="box-room">
        <a href="<?= BASE_URL . '?act=shop' ?>">
            <div class="living-room">
                <img src="uploads/Living-room.jpg" alt="">
                <div class="title-Living-room">Living room</div>
                <div class="Shop-col">Shop Collection</div>
            </div>
        </a>
        <a href="<?= BASE_URL . '?act=shop' ?>">
            <div class="bed-room">
                <img src="uploads/bedroom.jpg" alt="">
                <div class="title-bed-room">Bed room</div>
                <div class="Shop-col">Shop Collection</div>
            </div>
        </a>
        <a href="<?= BASE_URL . '?act=shop' ?>">
            <div class="ketchen-room">
                <img src="uploads/ketchen-room.jpg" alt="">
                <div class="title-kitchen-room">kitchen room</div>
                <div class="Shop-col">Shop Collection</div>
            </div>
        </a>
    </div>
    <div class="setion-shop">
        <div class="box-title">
            <div class="title-shop">Shop by categories</div>
        </div>
        <div class="all-box-product">
            <div class="box-product">
                <a href="<?= BASE_URL . '?act=shop' ?>">
                    <img src="uploads/categories-9.jpg" alt="">
                    <div class="title-product">Armchairs</div>
                </a>
            </div>
            <div class="box-product">
                <a href="<?= BASE_URL . '?act=shop' ?>">
                    <img src="uploads/categories-7.jpg" alt="">
                    <div class="title-product">Dining Chairs</div>
                </a>
            </div>
            <div class="box-product">
                <a href="<?= BASE_URL . '?act=shop' ?>">
                    <img src="uploads/categories-11.jpg" alt="">
                    <div class="title-product">Lighting</div>
                </a>
            </div>
            <div class="box-product">
                <a href="<?= BASE_URL . '?act=shop' ?>">
                    <img src="uploads/categories-6.jpg" alt="">
                    <div class="title-product">Sofas</div>
                </a>
            </div>
            <div class="box-product">
                <a href="<?= BASE_URL . '?act=shop' ?>">
                    <img src="uploads/categories-10.jpg" alt="">
                    <div class="title-product">Storage</div>
                </a>
            </div>
        </div>
    </div>
    <div class="box-product-sell">
        <div class="box-product-sell-2">
            <div class="in-title">
                <div class="word">
                    Deals of the days
                </div>
                <div class="see-deals">
                    <a href="">
                        View all deals
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="all-new-product">
                <?php foreach ($topSanPham as $product): ?>
                    <div class="new-product">
                        <div class="all-product">
                            <a href="<?= BASE_URL . '?act=chi-tiet-san-pham&id_san_pham=' . $product['id'] ?>" style="text-decoration: none;">
                                <div class="new-img-product">
                                    <img id="Pic-<?= $product['id'] ?>" src="<?= BASE_URL . $product['hinh_anh'] ?>" alt="">
                                    <div class="note-notif">
                                        <?php if ($product['gia_khuyen_mai']): ?>
                                            <div class="box-sell">
                                                -<?= round((($product['gia_san_pham'] - $product['gia_khuyen_mai']) / $product['gia_san_pham']) * 100) ?>%
                                            </div>
                                        <?php endif; ?>
                                        <div class="title-hot">Hot</div>
                                    </div>
                                    <div class="all-box-icon">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </div>
                                </div>
                                <div class="contents-new-product">
                                    <div class="star">
                                        <?php for ($i = 0; $i < 5; $i++): ?>
                                            <i class="fa-solid fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="view-product">
                                        (<?= $product['luot_xem'] ?> lượt xem)
                                    </div>
                                </div>
                            </a>
                            <div class="box-name-product">
                                <div class="name-product">
                                    <?= $product['ten_san_pham'] ?>
                                </div>
                                <div class="price-product">
                                    <?php if ($product['gia_khuyen_mai']): ?>
                                        <del><?= formatPrice($product['gia_san_pham']) ?></del>
                                        <span><?= formatPrice($product['gia_khuyen_mai']) ?> </span>
                                    <?php else: ?>
                                        <span><?= formatPrice($product['gia_san_pham']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="box-bg">
        <div class="box-img">
            <img class="pic-animation" src="uploads/text-animation.png" alt="">
            <img class="pic-chair" src="uploads/img-1.png" alt="">
        </div>
        <div class="box-content">
            <div class="title-content">
                Funori furniture
            </div>
            <div class="box-first-content">
                <div class="first-content">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="512" height="512" x="0" y="0" viewBox="0 0 511.981 511.981" style="enable-background:new 0 0 512 512" xml:space="preserve">
                        <g>
                            <path xmlns="http://www.w3.org/2000/svg" d="m90.645 158.847c-5.975 6.055-5.974 15.905.001 21.959l12.671 12.838c.189.192.235.483.114.726l-8.1 16.096c-3.834 7.618-.788 17 6.79 20.914l16.013 8.27c.241.124.375.388.335.655l-2.703 17.827c-1.277 8.421 4.521 16.392 12.926 17.769l17.789 2.915c.268.044.477.253.521.521l2.915 17.79c.975 5.947 5.263 10.578 10.663 12.331v186.862c0 13.853 16.757 20.874 26.628 11.133l67.6-66.72c.652-.645 1.715-.645 2.367 0l67.6 66.72c9.855 9.726 26.628 2.765 26.628-11.132v-89.696c0-4.143-3.357-7.5-7.5-7.5s-7.5 3.357-7.5 7.5v89.696c0 .19 0 .427-.394.592-.396.164-.563-.003-.697-.136l-13.842-13.662v-167.02l4.345-8.413c.123-.24.382-.376.654-.334l9.934 1.506v62.768c0 4.143 3.357 7.5 7.5 7.5s7.5-3.357 7.5-7.5v-62.162c5.407-1.75 9.688-6.384 10.663-12.335l2.915-17.792c.044-.266.253-.474.52-.518l17.79-2.915c8.403-1.377 14.202-9.347 12.926-17.768l-2.703-17.829c-.04-.268.094-.53.334-.654l16.015-8.271c7.577-3.915 10.623-13.297 6.789-20.913l-8.1-16.099c-.122-.241-.075-.532.114-.725l12.671-12.837c5.975-6.054 5.976-15.904 0-21.96l-12.67-12.836c-.19-.193-.237-.485-.115-.728l8.1-16.096c3.835-7.618.789-17-6.79-20.914l-16.013-8.27c-.241-.124-.375-.387-.335-.654l2.703-17.828c1.277-8.421-4.521-16.392-12.926-17.769l-17.791-2.912c-.268-.044-.477-.253-.521-.52l-2.915-17.79c-1.377-8.403-9.355-14.208-17.768-12.926l-17.829 2.703c-.271.041-.531-.095-.654-.335l-8.27-16.014c-3.913-7.577-13.297-10.624-20.914-6.79l-16.097 8.1c-.242.124-.533.075-.726-.114l-12.836-12.669c-6.055-5.976-15.906-5.976-21.959 0l-12.838 12.67c-.192.189-.483.236-.726.115l-16.097-8.102c-7.618-3.833-17-.785-20.913 6.791l-8.27 16.014c-.125.24-.384.374-.654.334l-17.829-2.703c-8.428-1.279-16.39 4.523-17.768 12.926l-2.915 17.792c-.044.267-.253.475-.519.519l-17.792 2.914c-8.402 1.379-14.201 9.349-12.925 17.768l2.703 17.829c.04.268-.094.531-.334.655l-16.014 8.27c-7.578 3.914-10.624 13.296-6.79 20.913l8.1 16.098c.121.241.075.533-.114.726zm99.867 324.266-13.842 13.662c-.134.134-.303.301-.697.135-.394-.165-.394-.401-.394-.592v-187.464l9.934-1.506c.271-.041.53.094.654.334l4.345 8.413zm115.957-14.805-38.758-38.253c-6.462-6.378-16.978-6.38-23.441 0l-38.758 38.253v-136.429c3.48.642 7.002.034 9.839-1.394l16.097-8.1c.24-.123.531-.076.726.114l12.838 12.67c5.987 5.91 15.88 6.001 21.959 0l12.838-12.67c.192-.189.483-.235.726-.115l16.098 8.102c2.992 1.506 6.529 2.008 9.838 1.393v136.429zm-189.64-329.768-8.1-16.098c-.154-.307-.031-.685.274-.842l16.015-8.271c5.958-3.077 9.285-9.6 8.28-16.23l-2.703-17.829c-.051-.34.184-.661.521-.717l17.791-2.914c6.63-1.087 11.813-6.271 12.896-12.897l2.915-17.789c.055-.338.379-.575.717-.522l17.829 2.703c6.625 1.003 13.153-2.321 16.23-8.281l8.27-16.014c.157-.305.534-.428.844-.274l16.097 8.102c5.993 3.014 13.229 1.875 18.005-2.839l12.838-12.67c.244-.24.641-.24.885 0l12.838 12.67c4.776 4.714 12.012 5.856 18.005 2.838l16.096-8.1c.312-.157.688-.031.845.273l8.27 16.014c3.076 5.959 9.595 9.283 16.23 8.282l17.83-2.703c.338-.059.66.183.716.521l2.915 17.79c1.086 6.628 6.27 11.811 12.897 12.896l17.789 2.915c.339.056.573.377.521.717l-2.703 17.829c-1.006 6.631 2.323 13.153 8.282 16.23l16.013 8.27c.306.157.429.535.274.843l-8.1 16.095c-3.017 5.993-1.877 13.229 2.837 18.008l12.67 12.836c.241.245.242.643.001.887l-12.672 12.838c-4.713 4.777-5.853 12.014-2.836 18.005l8.1 16.098c.154.307.031.686-.274.843l-16.015 8.271c-5.958 3.077-9.285 9.6-8.28 16.229l2.703 17.828c.051.341-.183.662-.521.718l-17.79 2.915c-6.63 1.087-11.813 6.271-12.896 12.896l-2.915 17.789c-.055.338-.378.575-.717.522l-1.518-.23h-.002l-16.31-2.473c-6.644-1.014-13.154 2.323-16.23 8.281l-8.27 16.014c-.117.228-.36.355-.604.339-.081-.005-.163-.026-.24-.065l-16.097-8.102c-5.994-3.015-13.229-1.874-18.005 2.839l-12.838 12.67c-.244.24-.641.24-.885 0l-12.837-12.669c-4.729-4.667-12.007-5.86-18.006-2.839l-16.096 8.1c-.311.157-.688.031-.845-.273l-8.27-16.014c-3.078-5.959-9.605-9.283-16.23-8.281l-16.31 2.473s-.003.001-.005.001l-1.514.229c-.351.051-.662-.183-.718-.521l-2.915-17.79c-1.086-6.628-6.27-11.812-12.897-12.897l-17.789-2.915c-.339-.056-.573-.377-.521-.717l2.703-17.828c1.005-6.631-2.323-13.154-8.282-16.231l-16.013-8.27c-.306-.157-.429-.535-.274-.843l8.1-16.096c3.018-5.993 1.877-13.229-2.837-18.006l-12.671-12.838c-.241-.244-.24-.642 0-.886l12.672-12.838c4.714-4.776 5.854-12.013 2.837-18.005z" fill="" data-original=""></path>
                            <path xmlns="http://www.w3.org/2000/svg" d="m160.579 169.826c0 52.609 42.801 95.411 95.411 95.411s95.411-42.802 95.411-95.411c0-52.61-42.801-95.412-95.411-95.412s-95.411 42.802-95.411 95.412zm95.411-80.412c44.339 0 80.411 36.072 80.411 80.412 0 44.339-36.072 80.411-80.411 80.411s-80.411-36.072-80.411-80.411 36.073-80.412 80.411-80.412z" fill="" data-original=""></path>
                            <path xmlns="http://www.w3.org/2000/svg" d="m222.827 184.625-3.653 21.296c-1.705 9.953 8.752 17.552 17.691 12.853l19.125-10.055 19.125 10.055c8.927 4.693 19.4-2.88 17.69-12.853l-3.652-21.296 15.473-15.083c7.233-7.05 3.235-19.346-6.758-20.795l-21.382-3.107-9.563-19.377c-4.471-9.055-17.394-9.055-21.866.001l-9.563 19.376-21.381 3.107c-9.996 1.449-13.992 13.747-6.759 20.795zm16.288-24.353c3.973-.579 7.404-3.073 9.177-6.67l7.698-15.599 7.696 15.596c1.774 3.6 5.206 6.094 9.182 6.673l17.213 2.501-12.454 12.14c-2.876 2.803-4.188 6.839-3.507 10.793l2.94 17.145-15.396-8.095c-3.552-1.867-7.795-1.867-11.348 0l-15.396 8.095 2.94-17.142c.681-3.957-.631-7.993-3.506-10.795l-12.454-12.141z" fill="" data-original=""></path>
                            <path xmlns="http://www.w3.org/2000/svg" d="m255.99 293.948c68.44 0 124.121-55.681 124.121-124.121 0-61.666-45.096-113.077-104.389-122.554-4.092-.65-7.936 2.132-8.59 6.223-.653 4.09 2.132 7.936 6.223 8.59 53.167 8.498 91.756 53.81 91.756 107.741 0 60.17-48.951 109.121-109.121 109.121s-109.121-48.951-109.121-109.121c0-54.045 40.29-100.49 93.719-108.034 4.102-.58 6.957-4.374 6.378-8.476-.58-4.103-4.384-6.954-8.476-6.378-60.67 8.569-106.621 60.715-106.621 122.888 0 68.44 55.681 124.121 124.121 124.121z" fill="" data-original=""></path>
                        </g>
                    </svg>
                </div>
                <div class="word-content">
                    <h3>BEST SEVICES</h3>
                    <p>
                        Nullam quis ante. Pellentesque libero tortor, tincidunt et, tinciduntamet est
                        <br>
                        platea dictumst. Praesent nec nisl a purus blandit viverra
                    </p>
                </div>
            </div>
            <div class="box-first-content">
                <div class="first-content">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="512" height="512" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve">
                        <g>
                            <g xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M414.004,303.627c-32.482,0-58.907,26.426-58.907,58.908c0,32.476,26.426,58.902,58.907,58.902    c32.487,0,58.908-26.426,58.908-58.902C472.912,330.053,446.486,303.627,414.004,303.627z M414.004,388.399    c-14.27,0-25.875-11.605-25.875-25.87c0-14.27,11.605-25.875,25.875-25.875s25.875,11.611,25.875,25.875    C439.88,376.793,428.274,388.399,414.004,388.399z" fill="" data-original=""></path>
                                </g>
                            </g>
                            <g xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M329.221,90.563H16.516C7.394,90.563,0,97.957,0,107.08v254.348c0,9.122,7.394,16.516,16.516,16.516h51.751v-33.032    H33.032V123.596h279.673v237.832h33.032V107.08C345.738,97.957,338.344,90.563,329.221,90.563z" fill="" data-original=""></path>
                                </g>
                            </g>
                            <g xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <rect x="149.196" y="344.912" width="222.417" height="33.032" fill="" data-original=""></rect>
                                </g>
                            </g>
                            <g xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M108.456,303.627c-32.482,0-58.908,26.426-58.908,58.908c0,32.476,26.426,58.902,58.908,58.902    c32.482,0,58.908-26.426,58.908-58.902C167.363,330.053,140.938,303.627,108.456,303.627z M108.456,388.399    c-14.27,0-25.875-11.605-25.875-25.87c0-14.27,11.605-25.875,25.875-25.875c14.27,0,25.875,11.611,25.875,25.875    C134.331,376.793,122.72,388.399,108.456,388.399z" fill="" data-original=""></path>
                                </g>
                            </g>
                            <g xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M495.484,227.647H329.221v33.032h149.746v84.232h-23.673v33.032h40.189c9.122,0,16.516-7.388,16.516-16.516V244.163    C512,235.041,504.606,227.647,495.484,227.647z" fill="" data-original=""></path>
                                </g>
                            </g>
                            <g xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M445.545,159.127c-2.901-5.274-8.451-8.555-14.474-8.555H329.221v33.032h92.083l37.684,68.52l28.947-15.922    L445.545,159.127z" fill="" data-original=""></path>
                                </g>
                            </g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                            <g xmlns="http://www.w3.org/2000/svg"></g>
                        </g>
                    </svg>
                </div>
                <div class="word-content">
                    <h3>Free shipping worldwide</h3>
                    <p>
                        Nullam quis ante. Pellentesque libero tortor, tincidunt et, tinciduntamet est
                        <br>
                        platea dictumst. Praesent nec nisl a purus blandit viverra
                    </p>
                </div>
            </div>
            <div class="box-button">
                <button>Discovery</button>
            </div>
        </div>
    </div>
    <div class="all-box-banner">
        <div class="box-first-banner">
            <div class="box-img-banner">
                <a href="">
                    <img src="uploads/banner-6-1.jpg" alt="">
                </a>
            </div>
            <div class="title-in-banner">
                <h3>Revive your retreat</h3>
                <a href="">
                    Shop Collection
                </a>
            </div>
        </div>
        <div class="box-first-banner">
            <div class="box-img-banner">
                <a href="">
                    <img src="uploads/banner-7-1.jpg" alt="">
                </a>
            </div>
            <div class="title-in-banner">
                <h3>From loveseats to sectionals.</h3>
                <a href="">
                    Shop Collection
                </a>
            </div>
        </div>
    </div>
    <div class="box-brand">
        <div class="in-brand">
            <a href="">
                <img src="uploads/brand-1-1.jpg" alt="">
            </a>
            <a href="">
                <img src="uploads/brand-2-1.jpg" alt="">
            </a>
            <a href="">
                <img src="uploads/brand-3-1.jpg" alt="">
            </a>
            <a href="">
                <img src="uploads/brand-4-1.jpg" alt="">
            </a>
            <a href="">
                <img src="uploads/brand-5-1.jpg" alt="">
            </a>
        </div>
    </div>
    <!-- Phần footer -->
    <div class="box-first-footer">
        <div class="contact">
            <h2>CONTACT US</h2>
            <div class="in">
                <div>Add :4 Copley Place, 7th Floor, Boston, MA 6</div>
                <div>Tell : 866.453.4748</div>
                <div>HR Fax: 810.222.5439</div>
                <div>sales@funorifurniture.com</div>
            </div>
        </div>
        <div class="contact">
            <h2>CATEGOIRES</h2>
            <div class="in">
                <a href="">
                    <div>Furniture</div>
                </a>
                <a href="">
                    <div>Tables</div>
                </a>
                <a href="">
                    <div>Seating</div>
                </a>
                <a href="">
                    <div>Desks & office </div>
                </a>
                <a href="">
                    <div>Storage</div>
                </a>
                <a href="">
                    <div>Bed & Bath</div>
                </a>
            </div>
        </div>
        <div class="contact">
            <h2>SERVICES</h2>
            <div class="in">
                <a href="">
                    <div>Sale</div>
                </a>
                <a href="">
                    <div>Quick Ship</div>
                </a>
                <a href="">
                    <div>New Designs</div>
                </a>
                <a href="">
                    <div>Accidental Fabric Protection</div>
                </a>
                <a href="">
                    <div>Furniture Care</div>
                </a>
                <a href="">
                    <div>Gift Cards</div>
                </a>
            </div>
        </div>
        <div class="contact">
            <h2>JOIN US</h2>
            <div class="in">
                <div style="margin-bottom: 25px;">Enter your email below to be the first to know
                    <br>
                    about new collections and product launches.
                </div>
                <div class="box-email">
                    <input type="text" placeholder="Email adress...">
                    <button type="submit">
                        <i class="fa-solid fa-envelope"></i>
                    </button>
                </div>
                <div class="icon-contact">
                    <ul>
                        <li>
                            <a href="">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <i class="fa-brands fa-dribbble"></i>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <i class="fa-brands fa-behance"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="box-second-footer">
        <div class="first-box">
            <div class="title">
                Copyright © 2022. All Right Reserved
            </div>
        </div>
        <div class="second-box">
            <div class="box-bank">
                <img src="uploads/payments-1.png" alt="">
            </div>
        </div>
    </div>
    <!-- <div style="margin-bottom: 600px;"></div> -->
</body>

</html>
<script src="https://kit.fontawesome.com/eda05fcf5c.js" crossorigin="anonymous"></script>
<script src="./js/main.js?v=<?php echo time() ?>"></script>

<style>
        * {
        margin: 0px auto;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        font-family: 'Questrial', sans-serif;
    }

    :root {
        --color-text: #585858;
        --Hover-icon: #FF9B42;
    }
    .pagination {
        display: flex;
        justify-content: center; /* Căn giữa */
        margin: 20px 0; /* Khoảng cách trên và dưới */
    }

    .pagination a {
        display: inline-block;
        padding: 10px 15px; /* Khoảng cách bên trong */
        margin: 0 5px; /* Khoảng cách giữa các nút */
        background-color: #f0f0f0; /* Màu nền cho nút */
        color: #333; /* Màu chữ */
        text-decoration: none; /* Bỏ gạch chân */
        border-radius: 5px; /* Bo góc */
        transition: background-color 0.3s; /* Hiệu ứng chuyển màu */
    }

    .pagination a:hover {
        background-color: #FF9B42; /* Màu nền khi hover */
        color: white; /* Màu chữ khi hover */
    }

    .pagination .active {
        background-color: #FF9B42; /* Màu nền cho nút đang hoạt động */
        color: white; /* Màu chữ cho nút đang hoạt động */
        pointer-events: none; /* Ngăn không cho nhấp vào nút đang hoạt động */
    }
    /* Phần hearder  */
    .header {
        width: 100%;
        /* height: 30.594px; */
        padding: 20px 0;
        background-color: white;
        /* position: relative; */
        /* position: fixed;
        z-index: 1; */
    }

    .header .content {
        width: 100%;
        height: 30.594px;
        padding: 0 30px 0 30px;
        display: flex;
        align-items: center;
        background-color: white;
    }

    .header .box-menu {
        width: 38%;
        background-color: white;
    }

    .box-menu .all-list-menu li {
        display: inline-block;
        padding-right: 15px;
    }

    /* khoảng cách các box trong phan menu */
    .padding-list-menu {                   
        padding: 0 15px 0 15px;
    }

    /* icon của list menu */
    .fa-solid {
        font-size: 14px;
        margin-left: 5px;
        color: var(--color-text);
        transition: 0.4s;
    }

    .box-menu .all-list-menu li a {
        text-decoration: none;
        font-size: 16px;
        color: var(--color-text);
        font-weight: 500;
        padding: 0 0 5px 0;
        transition: 0.4s;
        position: relative;
    }

    /* Hiệu ứng hover menu */
    .box-menu .all-list-menu li .hover-a::after {
        position: absolute;
        content: "";
        width: 0px;
        height: 3px;
        background-color: var(--Hover-icon);
        left: 0;
        bottom: 0;
        transition: all 0.4s ease-in-out;
    }

    .box-menu .all-list-menu li .hover-a:hover::after {
        width: 100%;
    }

    .box-menu .all-list-menu li a:hover {
        color: var(--Hover-icon);
    }

    .box-menu .all-list-menu li:hover .angle-down {
        color: var(--Hover-icon);
    }

    /* logo website */
    .box-logo {
        width: 23%;
        padding: 0 15px 0 15px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .logo img {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 50px;
    }

    /* Icon web */
    .box-icon {
        width: 39%;
        display: flex;
        justify-content: flex-end;
    }

    .box-icon a {
        text-decoration: none;
        font-size: 18px;
        margin: 0 12px 0 12px;
        color: var(--color-text);
        text-align: center;
        vertical-align: middle;
    }

    .search {
        font-size: 20px;
        transition: 1s;
    }

    .user {
        font-size: 20px;
        transition: 1s;
    }

    .heart {
        font-size: 20px;
        transition: 1s;
    }

    .cart {
        font-size: 20px;
        transition: 1s;
    }

    .search:hover, .user:hover, .heart:hover, .cart:hover {
        color: var(--Hover-icon);
        transform: translateY(-6px);
    }

    /* phần slide */
    .banner {
        width: 100%;
        height: 529.750px;
        margin-bottom: 60px;
        position: relative;
    }

    .banner img {
        width: 100%;
        height: 529.750px;
    }

    .banner .in-content {
        position: absolute;
        width: 100%;
        text-align: center;
        top: 35%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .in-content .title {
        font-size: 49px;
        color: white;
        margin-bottom: 10px;
        letter-spacing: 2.5px;
        transition: 1s;
    }

    .in-content .text-title {
        color: white;
        font-size: 16px;
        margin-bottom: 10px;
        letter-spacing: 1.3px;
        transition: 1s;
    }

    .in-content .all-button button {
        background-color: white;
        border: none;
        width: 179.531px;
        height: 40px;
        padding: 0 21px 0 21px;
        font-size: 12px;
        letter-spacing: 2.1078px;
        text-transform: uppercase;
        transition: 0.4s;
    }

    .in-content .all-button button:hover {
        color: white;
        background-color: var(--Hover-icon);
        cursor: pointer;
    }

    /* nút chuyển slide */
    #left, #right {
        /* display: none; */
        opacity: 0;
        width: 65px;
        height: 65px;
        border: none;
        border-radius: 40px;
        padding: 15px;
        text-align: center;
        transition: 0.5s;
    }

    /* Vị trí nút chuyển slide */
    #left {
        position: absolute;
        top: 50%;
        left: 30px;
        transform: translateY(50%);
    }

    #right {
        position: absolute;
        top: 50%;
        right: 30px;
        transform: translateY(50%);
    }

    #left i , #right i {
        font-size: 25px;
        color: var(--color-text);
    }

    #left:hover, #right:hover {
        background-color: var(--Hover-icon);
        cursor: pointer;
        transition: 0.4s;
    }

    #left:hover i, #right:hover i {
        color: white;
    }

    #left:active i, #right:active i {
        font-size: 20px;
    }

    /* hiện nút chuyển slide */
    .banner:hover #left, .banner:hover #right {
        opacity: 1;
        display: block;
    }

    /* Hiệu ứng chuyển động nội dung Design for life */
    .tran-box {
        transition: 1s;
    }

    .banner:hover .tran-box {
        transform: translateY(-9px);
    }

    /* list chuyển slide */
    #list {
        position: absolute;
        top: 95%;
        display: flex;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    #list ul {
        display: flex;
        gap: 30px;
    }

    #list ul li {
        list-style: none;
        width: 10px;
        height: 10px;
    }

    #list ul li button {
        width: 15px;
        height: 15px;
        border-radius: 20px;
        background-color: transparent;
        border: 1px solid white;
        transition: 0.4s;
        cursor: pointer;
    }

    #list ul li button:hover {
        background-color: var(--Hover-icon) !important;
    }

    /* phần giới thiệu */
    .box-room {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        margin-bottom: 60px;
    }

    .box-room .living-room, .bed-room, .ketchen-room {
        background-color: #FF9B42;
        width: 393.656px;
        height: 523.406px;
        overflow: hidden;
    }

    .box-room .living-room img, .bed-room img, .ketchen-room img {
        width: 100%;
        height: 100%;
        filter: brightness(90%);
        transition: all 0.5s ease-out;
    }

    .box-room .living-room, .bed-room, .ketchen-room {
        position: relative;
        display: flex;
        justify-content: center;
    }

    .living-room .title-Living-room, .title-bed-room, .title-kitchen-room {
        position: absolute;
        bottom: 9.5%;
        font-size: 30px;
        font-weight: 400;
        color: white;
        transition: 0.5s;
    }

    .living-room .Shop-col, .bed-room .Shop-col, .ketchen-room .Shop-col {
        position: absolute;
        bottom: 20px;
        color: white;
        opacity: 0;
        font-size: 14px;
        padding-bottom: 5px;
        border-bottom: 1px solid white;
        transition: 0.5s;
    }

    /* Phần hiệu ứng title room */
    .living-room:hover .title-Living-room, .bed-room:hover .title-bed-room, .ketchen-room:hover .title-kitchen-room {
        transform: translatey(-50px);
    }

    .living-room:hover .Shop-col, .bed-room:hover .Shop-col, .ketchen-room:hover .Shop-col {
        opacity: 1;
        transform: translatey(-50px);
    }

    /* Hiệu ứng ảnh room */
    .living-room:hover img, .bed-room:hover img, .ketchen-room:hover img {
        transform: scale(1.11, 1.11);
    }

    /* Phần shop by */
    .all-box-product {
        display: flex;
        justify-content: space-evenly;
        flex-wrap: wrap;
        gap: 60px;
    }

    .setion-shop {
        width: 100%;
        min-height: 537.188px;
        padding: 100px 15px;
        /* background-color: #FF9B42; */
        background-color: whitesmoke;
        margin-bottom: 80px;
    }

    .setion-shop .box-title {
        width: 100%;
        height: 80px;
    }

    .box-title .title-shop {
        font-size: 30px;
        text-align: center;
        opacity: 70%;
    }

    .box-product {
        width: 177px;
        height: 250px;
        /* background-color: blueviolet; */
        position: relative;
        overflow: hidden;
    }

    /* Phần hiệu ứng */
    .box-product::after {
        position: absolute;
        content: "";
        width: 0%;
        height: 5px;
        background-color: var(--Hover-icon);
        bottom: 0;
        left: 50%;
        transform: translate(-50%, -50%);
        transition: all 0.5s ease-in-out;
    }

    .box-product:hover::after {
        width: 100%;
    }

    .box-product img {
        width: 100%;
        height: 177px;
        border-radius: 88.5px;
        margin-bottom: 30px;
        transition: 0.4s;
    }

    .box-product:hover img {
        border-radius: 30px;
        /* transform: scale(1.1, 1.1); */
    }

    .box-product a {
        text-decoration: none;
        color: black;
    }

    .box-product .title-product {
        text-align: center;
        font-size: 18px;
        opacity: 80%;
        position: relative;
    }

    /* Sản phẩm nổi bật (new product) */
    .box-product-sell {
        width: 100%;
        min-height: 647.391px;
        padding: 0 15px;
        margin-bottom: 40px;
        /* background-color: #FF9B42; */
        margin-bottom: 40px;
    }

    .box-product-sell .box-product-sell-2 {
        width: 100%;
        height: 100%;
        padding: 0 15px;
        /* background-color: aqua; */
    }

    .box-product-sell-2 .in-title {
        width: 100%;
        height: 57px;
        /* background-color: bisque; */
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 50px;
        flex-wrap: wrap;
    }

    .in-title .word  {
        font-size: 40px;
        font-weight: 400;
        color: var(--color-text);
    }

    .in-title .see-deals {
        font-size: 14px;
    }

    .see-deals a .fa-arrow-right {
        font-size: 15px;
    }

    .in-title .see-deals a {
        color: var(--color-text);
        font-weight: 400;
        text-decoration: none;
        line-height: 1.7px;
        padding-bottom: 3.5px;
        position: relative;
        transition: 0.4s;
    }

    .in-title .see-deals a:hover {
        color: var(--Hover-icon);
    }

    .in-title .see-deals a:hover i {
        color: var(--Hover-icon);
    }

    /* Phần hiệu ứng xem chi tiết */
    .in-title .see-deals a::after {
        content: "";
        position: absolute;
        width: 0%;
        height: 2px;
        bottom: 0;
        left: 0;
        background-color: var(--Hover-icon);
        transition: all 0.4s ease-in;
    }

    .in-title .see-deals a:hover::after {
        width: 100%;
    }

    /* Phần new product */
    .all-new-product {
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .box-product-sell-2 .new-product {
        /* width: 424px; */
        width: 394px;
        height: 511.594px;
        /* padding: 0 15px; */
        /* background-color: aqua; */
    }

    .new-product .new-img-product {
        width: 100%;
        height: 394px;
        margin-bottom: 15px;
        position: relative;
        overflow: hidden;
    }

    .new-img-product img {
        width: 100%;
        height: 100%;
    }

    .new-img-product .note-notif .box-sell {
        position: absolute;
        top: 10px;
        left: 10px;
        width: 50px;
        height: 24px;
        background-color: #5E2BFF;
        color: white;
        padding: 0 7px;
        font-size: 14px;
        text-align: center;
        line-height: 24px;
    }

    .new-img-product .note-notif .title-hot {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 50px;
        height: 24px;
        background-color: #FF4365;
        color: white;
        padding: 0 7px;
        font-size: 14px;
        text-align: center;
        line-height: 24px;
    }

    /* Phần icont heart và search trong new product */
    .new-img-product .all-box-icon {
        position: absolute;
        bottom: 30px;
        right: 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        color: var(--color-text);
    }

    .all-box-icon .fa-heart {
        font-size: 20px;
        background-color: white;
        width: 40px;
        height: 40px;
        border-radius: 25px;
        text-align: center;
        line-height: 40px;
        transform: translateX(123%);
        opacity: 0;
        transition: all 0.4s ease-in-out;
    }

    .all-box-icon .fa-magnifying-glass {
        font-size: 20px;
        background-color: white;
        width: 40px;
        height: 40px;
        border-radius: 25px;
        text-align: center;
        line-height: 40px;
        transform: translateX(123%);
        opacity: 0;
        transition: all 0.6s ease-in-out;
    }

    .new-img-product:hover .all-box-icon .fa-heart, .new-img-product:hover .all-box-icon .fa-magnifying-glass {
        transform: translateX(0%);
        opacity: 1;
    }

    .all-box-icon .fa-heart:hover, .all-box-icon .fa-magnifying-glass:hover  {
        background-color: var(--Hover-icon);
        color: white;
    }

    /* end icon new product */

    .new-product .contents-new-product {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    .contents-new-product .star i {
        color: #FCAD02;
        font-size: 15px;
    }

    .contents-new-product .view-product {
        color: rgb(170, 168, 168);
        opacity: 90%;
        font-size: 12px;
    }

    .new-product .box-name-product {
        text-align: center;
        line-height: 30px;
        color: var(--color-text);
    }

    .box-name-product .price-product del {
        color: rgb(170, 168, 168);
    }

    .box-name-product .price-product span {
        color: var(--color-text);
        font-weight: 700;
    }

    .new-product:hover .price-product {
        display: none;
    }

    .buttom-1 {
        display: none;
        transition: 1s;
    }

    .buttom-1 button {
        width: 170px;
        height: 30px;
        padding: 0 0px;
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        background-color: var(--Hover-icon);
        border: 1px solid var(--Hover-icon);
        color: white;
        border-radius: 7px;
        vertical-align: middle;
        transition: all 0.3s ease-in-out;
        cursor: pointer;
    }

    .buttom-1 button:hover {
        background-color: white;
        color: var(--Hover-icon);
    }

    .buttom-1 button:active {
        background-color: var(--Hover-icon);
        color: white;
    }

    .buttom-1 button i {
        color: white;
    }

    .buttom-1 button:hover i {
        color: var(--Hover-icon);
    }

    .buttom-1 button:active i {
        color: white;
    }

    .new-product:hover .buttom-1 {
        display: block;
    }
    /* End new product */

    /* background bg */
    .box-bg {
        width: 100%;
        height: 699px;
        padding: 55px 15px 15px 15px;
        margin-bottom: 80px;
        background-image: url("../uploads/bg-3-1.jpg");
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center center;
        position: relative;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .box-bg .box-img {
        width: 545px;
        height: 629px;
        position: absolute;
        right: 60px;
        /* background-color: black; */
    }

    .box-bg .box-img .pic-chair {
        width: 545px;
        height: 629px;
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
    }

    .box-bg .box-img .pic-animation {
        position: absolute; 
        z-index: 2;
        right: 264px;
        animation: rotation 15s infinite linear;
    }

    @keyframes rotation {
        0% {transform: rotate(0deg)}
        100% {transform: rotate(360deg)}
    }

    .box-bg .box-content {
        width: 100%;
        height: 100%;
        /* background-color: #5E2BFF; */
        padding: 0 15px;
        justify-content: center;
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        font-weight: 400;
    }

    .box-content .title-content {
        width: 100%;
        height: 95px;
        font-size: 50px;
        color: white;
    }

    .box-first-content {
        width: 100%;
        height: 124.391px;
        display: flex;
        flex-wrap: wrap;
    }

    .box-content .first-content {
        width: 71px;
        height: 71px;
        padding: 20px;
        background-color: var(--Hover-icon);
        border-radius: 40px;
        margin-right: 20px;
    }

    .box-content .first-content svg {
        width: 31px;
        height: 31px;
        color: white;
        fill: white;
    }

    .box-first-content .word-content {
        font-size: 14px;
        color: white;
        text-align: left;
    }

    .box-first-content .word-content h3 {
        margin-bottom: 15px;
        font-weight: none;
        letter-spacing: 3px;
        font-weight: 400;
        font-size: 14px;
    }

    .box-first-content .word-content p {
        line-height: 1.7;
    }

    .box-button button {
        width: 163px;
        height: 40px;
        padding: 0 35px;
        background-color: var(--color-text);
        color: white;
        border: none;
        text-transform: uppercase;
        letter-spacing: 3px;
        transition: 0.4s ease-in-out;
    }

    .box-button button:hover {
        background-color: var(--Hover-icon);
    }

    .all-box-banner {
        width: 100%;
        height: 591px;
        padding: 0 15px;
        margin-bottom: 80px;
        /* background-color: #FF4365; */
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }

    .all-box-banner .box-first-banner {
        width: 635px;
        height: 591px;
        padding: 0 15px;
        /* background-color: #5E2BFF; */
    }

    .box-first-banner .box-img-banner {
        width: 100%;
        height: 469px;
        margin-bottom: 40px;
        overflow: hidden;
    }

    .box-first-banner .box-img-banner img {
        width: 100%;
        height: 100%;
        transition: all 0.4s ease-in-out;
    }

    .box-first-banner .box-img-banner a:hover img {
        transform: scale(1.11, 1.11);
    }

    .title-in-banner h3 {
        font-size: 34px;
        font-weight: 400;
        margin-bottom: 15px;
        opacity: 80%;
    }

    .title-in-banner a {
        padding-bottom: 3px;
        text-decoration: none;
        font-size: 14px;
        color: black;
        position: relative;
    }

    .title-in-banner a::before {
        content: "";
        width: 100%;
        height: 1px;
        position: absolute;
        right: 0;
        bottom: 0;
        background-color: black;
        transition: all 0.4s ease-out;
    }

    .title-in-banner a:hover::before {
        width: 0%;
    }

    .title-in-banner a::after {
        content: "";
        width: 2%;
        height: 1px;
        position: absolute;
        left: 0;
        bottom: 0;
        background-color: var(--Hover-icon);
        transition: all 0.4s ease-in;
        /* transition-delay: 0.8s; */
    }

    .title-in-banner a:hover::after {
        width: 100%;
    }

    .box-brand {
        width: 100%;
        height: 182px;
        padding: 0 15px;
        /* background-color: #FCAD02; */
        border-top: 1px solid rgb(204, 202, 202);
    }

    .box-brand .in-brand {
        width: 100%;
        height: 100%;
        /* background-color: #5E2BFF; */
        padding: 0 15px;
        display: flex;
        justify-content: center;
        /* justify-content: space-between; */
        gap: 20px;
        flex-wrap: wrap;
    }

    .box-brand .in-brand a img {
        padding: 0 15px;
        width: 100%;
        height: 100%;
    }

    .box-first-footer {
        width: 100%;
        height: 305px;
        padding: 55px 15px 45px 15px;
        background-color: #F6F6F6;
        border-bottom: 1px solid rgb(204, 202, 202);
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-top: 60px;
    }

    .contact {
        width: 317.750px;
        height: 205.391px;
        font-size: 14px;
        font-weight: 400;
        padding: 0 15px;
    }

    .contact h2 {
        font-size: 14px;
        font-weight: 550;
        letter-spacing: 2px;
        margin-bottom: 20px;
    }

    .contact .in {
        line-height: 2;
        color: var(--color-text);
    }

    .contact .in a {
        text-decoration: none;
        color: var(--color-text);
        transition: all 0.2s ease-in-out;
    }

    .contact .in a:hover {
        color: var(--Hover-icon);
    }

    .box-email {
        display: flex;
        margin-bottom: 25px;
    }

    .box-email input {
        width: 224.750px;
        height: 50px;
        padding: 0 15px;
        border: none;
        outline: none;
    }

    .box-email button {
        border: none;
    }

    .box-email i {
        font-size: 25px;
        padding: 0 20px;
        color: white;
        line-height: 2;
        background-color: var(--color-text);
        cursor: pointer;
    }

    .box-email i:hover {
        background-color: var(--Hover-icon);
    }

    .icon-contact li {
        /* margin: 0 10px; */
        list-style: none;
        display: inline-block;
        transition: 0.4s;
    }

    .icon-contact li:hover {
        color: var(--Hover-icon);
    }

    .icon-contact ul li:first-child {
        margin-right: 10px;
    }

    .icon-contact ul li:nth-child(2) {
        margin: 0 10px;
    }

    .icon-contact ul li:nth-child(3) {
        margin: 0 10px;
    }

    .icon-contact ul li:last-child {
        margin-left: 10px;
    }

    .box-second-footer {
        width: 100%;
        height: 72px;
        padding: 10px 15px;
        background-color: #F6F6F6;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .box-second-footer .first-box, .box-second-footer .second-box {
        width: 635.500px;
        height: 52px;
        padding: 10px 15px;
        /* background-color: #5E2BFF; */
        line-height: 2.5;
    }

    .box-second-footer .first-box .title {
        font-size: 14px;
        color: var(--color-text);
        display: flex;
        justify-content: flex-start;
    }

    .second-box .box-bank {
        display: flex;
        justify-content: flex-end;
    }


</style>