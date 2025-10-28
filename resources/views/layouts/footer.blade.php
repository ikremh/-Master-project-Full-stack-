{{-- resources/views/layouts/footer.blade.php --}}

<footer class="footer-custom mt-5">
    <div class="container">
        <div class="row">
            
            <div class="col-md-4 mb-4">
                <h5 class="text-primary fw-bold"><i class="fas fa-building me-2"></i> الشرق لمواد البناء</h5>
                <p class="small text-muted">نوفر أجود مواد البناء والتشطيبات لضمان جودة مشاريعك وسلامتها.</p>
            </div>
            
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">روابط سريعة</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-white text-decoration-none small">الرئيسية</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-white text-decoration-none small">المنتجات</a></li>
                    <li><a href="{{ route('cart.show') }}" class="text-white text-decoration-none small">السلة</a></li>
                    <li><a href="#" class="text-white text-decoration-none small">سياسة الخصوصية</a></li>
                </ul>
            </div>
            
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">تواصل معنا</h5>
                <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt me-2"></i> عمان، الأردن</p>
                <p class="small text-muted mb-1"><i class="fas fa-phone me-2"></i> 96279XXXXXXX+</p>
                <p class="small text-muted mb-1"><i class="fas fa-envelope me-2"></i> info@alsharq.com</p>
            </div>
            
        </div>
        <hr class="text-muted">
        <div class="text-center small text-muted">
            &copy; {{ date('Y') }} الشرق لمواد البناء. جميع الحقوق محفوظة.
        </div>
    </div>
</footer>