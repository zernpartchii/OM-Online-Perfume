<div class="modal" id="auth-modal" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title" aria-hidden="true">
    <div class="modal-dialog">
        <button type="button" class="icon-btn modal-close" data-auth-close aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
        <aside class="modal-aside">
            <img src="{{ asset('assets/image/slider/slider1.jpg') }}" alt="" loading="lazy">
            <span class="eyebrow">Members</span>
            <h3 id="auth-modal-title">Your fragrance wardrobe, in one place</h3>
            <ul>
                <li><i class="bi bi-check2" aria-hidden="true"></i> Track every order from placement to delivery</li>
                <li><i class="bi bi-check2" aria-hidden="true"></i> Save delivery addresses for faster checkout</li>
                <li><i class="bi bi-check2" aria-hidden="true"></i> Keep a wishlist and review your purchases</li>
            </ul>
        </aside>
        <div class="modal-body">
            @include('partials.shop.auth-forms', ['context' => 'modal', 'initial' => 'login'])
        </div>
    </div>
</div>
