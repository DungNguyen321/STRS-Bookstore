<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/Helper.php';

    $cartAction = isset($_GET['id']) || isset($_GET['del-cart-id']) || isset($_GET['type']) || isset($_POST['update_amount']);
    if ($cartAction && empty($_SESSION['Username'])) {
        header('Location: ' . BASE_URL . '/sign.php');
        exit;
    }
    // Thêm sản phẩm vào giỏ hàng
    if (isset($_GET['id'])) {
        $isbn = addslashes((string)$_GET['id']);
        $username = addslashes($_SESSION['Username']);
        $existing = Database::GetData("SELECT * FROM carts WHERE ISBN = '$isbn' AND Username = '$username'", ['row' => 0]);
        if ($existing) {
            $sql = "UPDATE carts SET Amount = Amount + 1, UpdatedAt = NOW(3) WHERE ISBN = '$isbn' AND Username = '$username'";
        } else {
            $sql = "INSERT INTO carts (ISBN, Username, Amount, UpdatedAt) VALUES ('$isbn', '$username', 1, NOW(3))";
        }
        Database::NonQuery($sql);

        // Mua ngay: thêm sản phẩm rồi chuyển thẳng đến giỏ để xác nhận đơn.
        if (isset($_GET['buy_now']) && $_GET['buy_now'] == '1') {
            header('Location: ' . BASE_URL . '/cart.php');
            exit;
        }
    }

    // Cập nhật số lượng sản phẩm
    if (isset($_POST['update_amount'])) {
        $isbn = addslashes((string)($_POST['isbn'] ?? ''));
        $amount = max(1, (int)($_POST['amount'] ?? 1));

        $sql = "UPDATE carts SET Amount = $amount, UpdatedAt = NOW(3) WHERE ISBN = '$isbn' AND Username = '" . addslashes($_SESSION['Username']) . "'";
        Database::NonQuery($sql);
    }

    // Xoá sản phẩm trong giỏ hàng
    if (isset($_GET['del-cart-id'])) {
        $isbn = addslashes((string)$_GET['del-cart-id']);

        $sql = "DELETE FROM carts WHERE ISBN = '$isbn' AND Username = '" . addslashes($_SESSION['Username']) . "'";
        Database::NonQuery($sql);
    }

    function CreateOrderID()
    {
        $str = 'STRS';
        for ($i = 1; $i < 8; $i++) {
            $str .= rand(0, 9);
        }
        return $str;
    }

    // Tạo đơn hàng
    if (isset($_GET['type']) && $_GET['type'] == 'payment') {
        $sql = "SELECT * FROM carts WHERE Username = '" . $_SESSION['Username'] . "'";
        $carts = Database::GetData($sql);

        if ($carts) {
            $orderID = CreateOrderID();
            $sql = "SELECT SUM(Amount * Price) FROM carts, books WHERE carts.ISBN = books.ISBN AND Username = '" . $_SESSION['Username'] . "'";
            $totalMoney = Database::GetData($sql, ['row' => 0, 'cell' => 0]);

            $sql = "INSERT INTO orders VALUES ('$orderID', $totalMoney, $totalMoney, 0, NULL, NOW(3), '" . $_SESSION['Username'] . "')";
            Database::NonQuery($sql);

            foreach ($carts as $cart) {
                $sql = "INSERT INTO order_details VALUES (null, '" . $cart['ISBN'] . "', '$orderID', " . $cart['Amount'] . ')';
                Database::NonQuery($sql);
            }

            $sql = "DELETE FROM carts WHERE Username = '" . $_SESSION['Username'] . "'";
            Database::NonQuery($sql);
        }
    }
?>
<?php include 'header.php'; ?>
<div class="product-big-title-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="product-bit-title text-center">
                    <h2>Giỏ hàng của bạn</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="single-product-area">
    <div class="zigzag-bottom"></div>
    <div class="container">
        <div class="product-content-right">
            <div class="woocommerce">
                <form method="post" action="#">
                    <table cellspacing="0" class="shop_table cart">
                        <thead>
                            <tr>
                                <th>ISBN</th>
                                <th>Tên sách</th>
                                <th>Ảnh</th>
                                <th>Giá</th>
                                <th width="125">Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Xoá</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if (isset($_SESSION['Username'])) {
                                    $sql = "SELECT * FROM carts, books WHERE books.ISBN = carts.ISBN AND Username = '" . $_SESSION['Username'] . "' ORDER BY carts.UpdatedAt DESC";
                                    $carts = Database::GetData($sql);

                                    if ($carts) {
                                    foreach ($carts as $cart) {?>
                            <tr class="cart_item">
                                <td class="product-name"><?=htmlspecialchars($cart['ISBN'])?></td>
                                <td class="product-name"><?=htmlspecialchars($cart['BookTitle'])?></td>
                                <td class="product-thumbnail"><img class="shop_thumbnail" src="<?=Url($cart['Thumbnail'])?>"></td>
                                <td class="product-name"><?=Helper::Currency($cart['Price'])?></td>
                                <td class="product-quantity">
                                    <div class="quantity buttons_added">
                                        <form method="POST">
                                            <input name="isbn" value="<?=htmlspecialchars($cart['ISBN'])?>" hidden>
                                            <input name="amount" type="number" size="4" class="input-text qty text" min="1" value="<?=$cart['Amount']?>">
                                            <button name="update_amount" class="btn btn-primary"><i class="fas fa-save"></i></button>
                                        </form>
                                    </div>
                                </td>
                                <td class="product-name"><?=Helper::Currency($cart['Price'] * $cart['Amount'])?></td>
                                <td class="product-remove"><a title="Xoá sản phẩm" class="remove" href="?del-cart-id=<?=htmlspecialchars($cart['ISBN'])?>">×</td>
                            </tr>
                            <?php }
                                    }
                                }
                            ?>
                            <tr>
                                <td class="actions" colspan="6">
                                    <div class="coupon">
                                        <label for="coupon_code">Khuyến mãi:</label>
                                        <input type="text" placeholder="Mã khuyến mãi" value="" id="coupon_code" class="input-text" name="coupon_code">
                                        <input type="submit" value="Kiểm tra mã" name="apply_coupon" class="button">
                                    </div>
                                    <?php
                                        if (isset($_SESSION['Username'])) {
                                            echo '<a href="?type=payment" class="btn btn-lg btn-success">Tạo đơn hàng</a>';
                                        }
                                    ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>

                <div class="cart-collaterals">
                    <div class="cart_totals">
                        <h2>Tổng tiền giỏ hàng</h2>
                        <?php
                            $totalMoney = 0;
                            if (isset($_SESSION['Username'])) {
                                $sql = "SELECT SUM(Amount * Price) FROM carts, books WHERE carts.ISBN = books.ISBN AND Username = '" . $_SESSION['Username'] . "'";
                                $totalMoney = Database::GetData($sql, ['row' => 0, 'cell' => 0]);
                            }
                        ?>
                        <table cellspacing="0">
                            <tbody>
                                <tr class="cart-subtotal">
                                    <th>Tổng đơn hàng: </th>
                                    <td><span class="amount"><?=number_format($totalMoney)?> đ</span></td>
                                </tr>
                                <tr class="shipping">
                                    <th>Vận chuyển: </th>
                                    <td>Miễn phí vận chuyển</td>
                                </tr>
                                <tr class="order-total">
                                    <th>Tổng tiền: </th>
                                    <td><strong><span class="amount"><?=number_format($totalMoney)?> đ</span></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'?>