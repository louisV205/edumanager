<dialog id="edu-confirm" aria-labelledby="edu-confirm-title" aria-describedby="edu-confirm-copy">
    <form method="dialog">
        <div class="edu-prompt">
            <span class="edu-symbol" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path class="logout" d="M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h5m-1-9h12m-5-5 5 5-5 5"/>
                    <path class="delete" d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>
                    <path class="check" d="m4 12 5 5L20 6"/>
                </svg>
            </span>
            <div><h2 id="edu-confirm-title"></h2><p id="edu-confirm-copy"></p></div>
            <button class="edu-close" type="submit" value="cancel" aria-label="Đóng">×</button>
        </div>
        <div class="edu-decisions">
            <button type="submit" value="cancel" autofocus>Hủy</button>
            <button type="submit" value="accept">Xác nhận</button>
        </div>
    </form>
</dialog>
<script src="{{ asset('js/portal.js') }}" defer></script>
