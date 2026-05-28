<?php
session_start();
include 'db.php';


if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: my_project3.php");
    exit();
}

$total_amount = 0;
$total_original = 0; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Book Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        
        
        .nav-header { background: #fff; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .nav-logo { font-weight: 700; color: #d81b60; font-size: 24px; text-decoration: none; }
        .nav-buttons { display: flex; gap: 15px; }
        .nav-btn { text-decoration: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; transition: 0.3s; }
        .btn-home { background: #e9ecef; color: #333; }
        .btn-cart { background: #d81b60; color: #fff; }
        .btn-logout { background: #343a40; color: #fff; }

        .checkout-container { max-width: 900px; margin: 40px auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        h2 { text-align: center; color: #d81b60; font-weight: 600; margin-bottom: 30px; }
        
    
        .item-list { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .item-list th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; }
        .item-list td { padding: 15px; border-bottom: 1px solid #f9f9f9; }
        .qty-controls { display: flex; align-items: center; gap: 10px; }
        .qty-btn { width: 32px; height: 32px; border: 1px solid #ddd; background: #fff; border-radius: 6px; cursor: pointer; font-size: 18px; }
        .qty-btn:hover { background: #d81b60; color: white; border-color: #d81b60; }
        .qty-val { font-weight: 600; width: 25px; text-align: center; }

        .order-summary { text-align: right; padding: 20px; background: #fffcfd; border-radius: 12px; border: 1px solid #fce4ec; }
        .total-price { color: #28a745; font-size: 26px; font-weight: 700; }

        /* Form Controls */
        .form-section-title { color: #333; border-left: 5px solid #d81b60; padding-left: 15px; margin: 40px 0 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px; }
        .form-group input, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; font-family: 'Poppins'; transition: 0.3s; }

        .input-error { border-color: #ff4d4d !important; background-color: #fff55; box-shadow: 0 0 5px rgba(255, 77, 77, 0.3); }

        
        .payment-methods { display: flex; gap: 10px; margin-top: 15px; }
        .method-option { flex: 1; border: 2px solid #eee; padding: 15px; border-radius: 12px; text-align: center; cursor: pointer; transition: 0.3s; }
        .method-option input { display: none; }
        .active-method { border-color: #d81b60; background-color: #fff0f5; }

        .payment-details-box { display: none; margin-top: 20px; padding: 20px; border-radius: 12px; border: 1px dashed #d81b60; background: #fdfdfd; }
        .confirm-btn { width: 100%; background: #d81b60; color: white; border: none; padding: 18px; border-radius: 12px; font-size: 18px; font-weight: 600; cursor: pointer; margin-top: 30px; }
    </style>
</head>
<body>

<div class="nav-header">
    <a href="my_project3.php" class="nav-logo">BOOK SHOP</a>
    <div class="nav-buttons">
        <a href="my_project3.php" class="nav-btn btn-home">🏠 Home</a>
        <a href="view_cart.php" class="nav-btn btn-cart">🛒 Cart</a>
        <a href="my_project2.php" class="nav-btn btn-logout">🚪 Logout</a>
    </div>
</div>

<div class="checkout-container">
    <h2>Secure Checkout</h2>
    
    <table class="item-list">
        <thead>
            <tr>
                <th>Item Details</th>
                <th>Price</th>
                <th style="text-align:center;">Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $counts = array_count_values($_SESSION['cart']); 
            foreach ($counts as $id => $qty) {
                $id = mysqli_real_escape_string($conn, $id);
                $res = mysqli_query($conn, "SELECT id, title, price FROM books WHERE id = '$id'");
                if ($row = mysqli_fetch_assoc($res)) {
                    $original_price = $row['price'];
                    $offered_price = $row['price'] * 0.5; // 50% Offer
                    
                    $sub_original = $original_price * $qty;
                    $sub_offered = $offered_price * $qty;
                    
                    $total_original += $sub_original;
                    $total_amount += $sub_offered;

                    echo "<tr>
                            <td>{$row['title']}</td>
                            <td><span style='text-decoration:line-through; color:#999; font-size:12px;'>Rs. ".number_format($original_price, 2)."</span><br>Rs. " . number_format($offered_price, 2) . "</td>
                            <td>
                                <div class='qty-controls'>
                                    <button type='button' class='qty-btn' onclick='changeQty(this, $id, -1, {$row['price']})'>−</button>
                                    <span class='qty-val'>$qty</span>
                                    <button type='button' class='qty-btn' onclick='changeQty(this, $id, 1, {$row['price']})'>+</button>
                                </div>
                            </td>
                            <td>Rs. <span class='row-sub'>" . number_format($sub_offered, 2) . "</span></td>
                          </tr>";
                }
            }
            $total_saved = $total_original - $total_amount;
            ?>
        </tbody>
    </table>

    <div class="order-summary">
        <p style="margin: 0; color: #666; font-size: 14px;">Total Original Price: Rs. <span id="original-total"><?php echo number_format($total_original, 2); ?></span></p>
        <p style="margin: 5px 0; color: #d81b60; font-weight: 600; font-size: 1.1rem;">
            🎁 your special offer: Rs. <span id="save-total"><?php echo number_format($total_saved, 2); ?></span>
        </p>
        <hr style="border: 0; border-top: 1px solid #fce4ec; margin: 10px 0;">
        <span style="font-size: 16px;">Total Payable: </span>
        <span class="total-price" id="grand-total">Rs. <?php echo number_format($total_amount, 2); ?></span>
    </div>

    <form id="orderForm">
        <h4 class="form-section-title">Shipping Information</h4>
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
    <label>Email Address</label>
    <input type="email" name="email" id="email_addr" required placeholder="example@mail.com">
</div>
        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>Phone (10 Digits)</label>
                <input type="text" name="phone" id="phone_num" maxlength="10" required placeholder="07xxxxxxxx">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>District</label>
                <select name="district" required>
                    <option value="" disabled selected>Select District</option>
                    <?php 
                    $districts = ["Ampara", "Anuradhapura", "Badulla", "Batticaloa", "Colombo", "Galle", "Gampaha", "Hambantota", "Jaffna", "Kalutara", "Kandy", "Kegalle", "Kilinochchi", "Kurunegala", "Mannar", "Matale", "Matara", "Monaragala", "Mullaitivu", "Nuwara Eliya", "Polonnaruwa", "Puttalam", "Ratnapura", "Trincomalee", "Vavuniya"];
                    foreach($districts as $d) echo "<option value='$d'>$d</option>";
                    ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" required>
        </div>

        <h4 class="form-section-title">Payment Method</h4>
        <div class="payment-methods">
            <label class="method-option active-method" onclick="setPay('COD', this)">
                <input type="radio" name="payment_method" value="COD" checked> 💵 COD
            </label>
            <label class="method-option" onclick="setPay('Bank', this)">
                <input type="radio" name="payment_method" value="Bank Transfer"> 🏦 Bank
            </label>
            <label class="method-option" onclick="setPay('Card', this)">
                <input type="radio" name="payment_method" value="Card"> 💳 Card
            </label>
        </div>

        <div id="bank-box" class="payment-details-box">
            <b>Bank Details:</b> Commercial Bank | Acc: 8001234567 | Branch: Maharagama
        </div>

        <div id="card-box" class="payment-details-box">
            <div class="form-group"><label>Card Number (16 Digits)</label><input type="text" id="c_num" maxlength="19" placeholder="0000 0000 0000 0000"></div>
            <div style="display: flex; gap: 10px;">
                <div class="form-group" style="flex: 1;"><label>Expiry (MM/YY)</label><input type="text" id="c_exp" maxlength="5" placeholder="MM/YY"></div>
                <div class="form-group" style="flex: 1;"><label>CVC (3 Digits)</label><input type="text" id="c_cvc" maxlength="3" placeholder="000"></div>
            </div>
        </div>

        <button type="submit" class="confirm-btn">Confirm & Place Order</button>
    </form>
</div>

<script>
    
    function setInputError(id) {
        document.getElementById(id).classList.add('input-error');
    }

    function removeInputError(id) {
        document.getElementById(id).classList.remove('input-error');
    }

    document.getElementById('email_addr').oninput = function() {
    // සරල email validation එකක්
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (regex.test(this.value)) {
        removeInputError('email_addr');
    }
};

    // --- Validation Rules ---
    document.getElementById('phone_num').oninput = function() { 
        this.value = this.value.replace(/[^0-9]/g, ''); 
        if (this.value.length === 10) removeInputError('phone_num');
    };

    document.getElementById('c_cvc').oninput = function() { 
        this.value = this.value.replace(/[^0-9]/g, ''); 
        if (this.value.length === 3) removeInputError('c_cvc');
    };

    document.getElementById('c_num').oninput = function() {
        let v = this.value.replace(/\s+/g, '').replace(/[^0-9]/g, '');
        let f = v.match(/.{1,4}/g);
        this.value = f ? f.join(' ') : v;
        if (v.length === 16) removeInputError('c_num');
    };

    document.getElementById('c_exp').oninput = function() {
        let v = this.value.replace(/[^0-9]/g, '');
        if (v.length >= 2) {
            let month = parseInt(v.substring(0, 2));
            if (month < 1 || month > 12) {
                Swal.fire('Error', 'Enter valid month(01-12) !', 'error');
                this.value = ''; 
                setInputError('c_exp');
                return;
            }
            this.value = v.substring(0,2) + '/' + v.substring(2,4);
            if (this.value.length === 5) removeInputError('c_exp');
        } else { this.value = v; }
    };

    function setPay(m, el) {
        document.querySelectorAll('.method-option').forEach(o => o.classList.remove('active-method'));
        el.classList.add('active-method');
        el.querySelector('input').checked = true;
        document.getElementById('bank-box').style.display = (m === 'Bank') ? 'block' : 'none';
        document.getElementById('card-box').style.display = (m === 'Card') ? 'block' : 'none';
    }

    
    function changeQty(btn, id, d, p) {
        let span = btn.parentElement.querySelector('.qty-val');
        let current = parseInt(span.innerText);
        if (current + d < 1) return;
        fetch(`update_cart.php?id=${id}&delta=${d}`).then(() => {
            let newQty = current + d;
            span.innerText = newQty;
            
            
            let offerPrice = p * 0.5;
            btn.closest('tr').querySelector('.row-sub').innerText = (newQty * offerPrice).toLocaleString('en-US', {minimumFractionDigits: 2});
            
            
            let totalPayable = 0;
            document.querySelectorAll('.row-sub').forEach(s => totalPayable += parseFloat(s.innerText.replace(/,/g, '')));
            
            let totalOriginal = totalPayable / 0.5;
            let totalSaved = totalOriginal - totalPayable;
            
            document.getElementById('grand-total').innerText = 'Rs. ' + totalPayable.toLocaleString('en-US', {minimumFractionDigits: 2});
            document.getElementById('original-total').innerText = totalOriginal.toLocaleString('en-US', {minimumFractionDigits: 2});
            document.getElementById('save-total').innerText = totalSaved.toLocaleString('en-US', {minimumFractionDigits: 2});
        });
    }

    // 3. Form Submission & Alerts
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        document.querySelectorAll('input').forEach(i => i.classList.remove('input-error'));

        const phone = document.getElementById('phone_num').value;
        if (phone.length !== 10) { 
            Swal.fire('Error', 'Phone number must be 10 digits!', 'error'); 
            setInputError('phone_num');
            return; 
        }

        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const formData = new FormData(this);

        if (method === 'Card') {
            const cnum = document.getElementById('c_num').value.replace(/\s/g, '');
            const cexp = document.getElementById('c_exp').value;
            const ccvc = document.getElementById('c_cvc').value;
            
            let hasCardError = false;
            if (cnum.length !== 16) { setInputError('c_num'); hasCardError = true; }
            if (cexp.length !== 5) { setInputError('c_exp'); hasCardError = true; }
            if (ccvc.length !== 3) { setInputError('c_cvc'); hasCardError = true; }

            if (hasCardError) {
                Swal.fire('Error', 'Complete card details!', 'error'); return;
            }

            const otp = Math.floor(100000 + Math.random() * 900000).toString();
            Swal.fire({
                title: 'Bank Verification',
                html: 'Sent by the bank to confirm payment<b>' + otp + '</b>Enter the OTP code.',
                input: 'text',
                confirmButtonText: 'Verify',
                preConfirm: (val) => { if (val !== otp) Swal.showValidationMessage('OTP is incorrect.!'); }
            }).then((res) => { if(res.isConfirmed) process(formData); });
        } else { process(formData); }
    });

    function process(fd) {
        fetch('place_order.php', { method: 'POST', body: fd })
        .then(r => r.json()).then(data => {
            if(data.order_id) {
                Swal.fire({
                    title: 'Success!',
                    text: 'Your order is successful. Number: ' + data.order_id,
                    icon: 'success',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: '🏠 Home',
                    denyButtonText: '📍 Track',
                    cancelButtonText: '❌ Cancel',
                    confirmButtonColor: '#3085d6',
                    denyButtonColor: '#d81b60',
                    cancelButtonColor: '#333'
                }).then((res) => {
                    if (res.isConfirmed) window.location.href = 'my_project3.php';
                    else if (res.isDenied) window.location.href = 'track_order.php?order_id=' + data.order_id;
                    else if (res.isDismissed) window.location.href = 'my_project4.php?order_id=' + data.order_id;
                });
            }
        });
    }
</script>
</body>
</html>