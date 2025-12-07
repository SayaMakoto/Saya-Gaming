<div class="page-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>ĐIỀN THÔNG TIN LIÊN HỆ</h3>
                <span class="breadcrumb"><a href="<?= PATH ?>page=home">Home</a>  >  Liên Hệ</span>
            </div>
        </div>
    </div>
</div>
<div class="contact-page section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 align-self-center">
                <div class="left-text">
                    <div class="section-heading">
                        <h6>Saya Gaming</h6>
                        <h2>Say Hi!</h2>
                    </div>
                    <p>Saya Gaming là nơi bạn có thể tìm thấy những tựa game chất lượng với mức giá hợp lý và thông tin rõ ràng. Trang web được thiết kế đơn giản để người dùng dễ tìm kiếm, theo dõi khuyến mãi và chọn game nhanh chóng.  Saya Gaming hướng đến trải nghiệm mua game thân thiện, minh bạch và đáng tin cậy cho mọi game thủ.</p>
                    <ul>
                        <li><span>Địa chỉ</span> Số 20, Tăng Nhơn Phú, Phường Phước Long, TP.Hồ Chí Minh</li>
                        <li><span>Số điện thoại</span> 0785310575</li>
                        <li><span>Email</span> thuongmaya@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?page=contact" method="POST" class="form">
                                <label>Mã khách hàng</label>
                                    <input type="text" placeholder="Ma KH">
                                <label>Họ tên</label>
                                    <input type="text" placeholder="Hoten">
                                <label>Địa chỉ</label>
                                    <input type="text" placeholder="Dia chi">
                                <label>Email</label>
                                    <input type="email" placeholder="Email">
                                <label>Nội dung liên hệ</label>
                                    <textarea placeholder="Nội dung liên hệ"></textarea>
                                <button type="submit" value="submit">Lấy thông tin</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>