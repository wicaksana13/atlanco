<form method="POST" action="{{ route('logout') }}" class="atlan-logout-form" style="margin-top:16px">
    @csrf
    <button type="submit" class="atlan-logout-button" style="width:100%;display:flex;align-items:center;gap:10px;padding:11px 14px;border:1px solid rgba(255,255,255,.14);border-radius:10px;background:rgba(255,255,255,.06);color:inherit;font:inherit;font-size:14px;cursor:pointer">
        <span aria-hidden="true">↪</span>
        <span>Keluar</span>
    </button>
</form>
