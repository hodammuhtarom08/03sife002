@if(request()->is('profile'))
<div class="container mb-4">
    <div class="bg-primary text-white text-center py-3" style="font-size: 0.95rem;">
        &copy; 2026 UNPAM. All rights reserved.
    </div>
</div>
@else
<footer class="py-3 mt-auto">
    <div class="container">
        <p class="text-secondary mb-0" style="font-size: 0.95rem;">
            &copy; 2026 UNPAM -All rights reserved.
        </p>
    </div>
</footer>
@endif