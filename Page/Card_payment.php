<section class="bodycard-payment">
<div class="checkout-wrapper">
    <div class="card-perspective">
        <div class="card-wrapper" id="card-wrapper">
            <div class="card-face card-front">
                <div class="card-header">
                    <div class="chip"></div>
                    <div class="card-logo">VISA</div>
                </div>
                <div class="card-number-display" id="display-number">#### #### #### ####</div>
                <div class="card-footer">
                    <div class="info-group">
                        <span class="label">Card Holder</span>
                        <span class="val" id="display-name">FULL NAME</span>
                    </div>
                    <div class="info-group">
                        <span class="label">Expires</span>
                        <span class="val" id="display-date">MM/YY</span>
                    </div>
                </div>
            </div>

            <div class="card-face card-back">
                <div class="mag-strip"></div>
                <div class="signature-bar">
                    <span id="display-signature"></span>
                </div>
                <div class="cvv-display">
                    <label>CVV</label>
                    <div class="cvv-box" id="display-cvv">***</div>
                </div>
                <div class="card-logo-back">VISA</div>
            </div>
        </div>
    </div>

    <form class="payment-form">
        <h2 class="form-title">Payment Details</h2>
        
        <div class="input-box">
            <label>Card Number</label>
            <input type="text" id="input-number" maxlength="19" placeholder="0000 0000 0000 0000">
        </div>

        <div class="input-box">
            <label>Card Holder</label>
            <input type="text" id="input-name" maxlength="20" placeholder="NAME SURNAME">
        </div>

        <div class="form-row">
            <div class="input-box">
                <label>Expiration Date</label>
                <div class="date-group">
                    <select id="input-month">
                        <option value="" disabled selected>Month</option>
                        <option value="01">01</option><option value="02">02</option>
                        <option value="03">03</option><option value="04">04</option>
                        <option value="05">05</option><option value="06">06</option>
                        <option value="07">07</option><option value="08">08</option>
                        <option value="09">09</option><option value="10">10</option>
                        <option value="11">11</option><option value="12">12</option>
                    </select>
                    <select id="input-year">
                        <option value="" disabled selected>Year</option>
                        <option value="26">2026</option><option value="27">2027</option>
                        <option value="28">2028</option><option value="29">2029</option>
                        <option value="30">2030</option>
                    </select>
                </div>
            </div>
            <div class="input-box cvv-box-input">
                <label>CVV</label>
                <input type="password" id="input-cvv" maxlength="3" placeholder="***">
            </div>
        </div>

        <button type="button" class="pay-button" id="btn-pay">Pay Now</button>
    </form>
</div>
</section>