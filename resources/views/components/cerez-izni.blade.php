{{-- Ölçüm ve reklam kodları, ziyaretçi çerezleri kabul edene kadar çalışmaz (KVKK).
     cookie-banner kabul edilince "cerez-kabul" olayını yayar; "cerez-ayar" olayı kutuyu yeniden açar. --}}
@props(['anahtar' => 'kvkk_consent_type'])
<script>
    window.cerezIzni = function () {
        try { return localStorage.getItem(@js($anahtar)) === 'all'; } catch (e) { return false; }
    };
    (function () {
        function bekleyenleriCalistir() {
            document.querySelectorAll('script[data-cerez]').forEach(function (bekleyen) {
                var betik = document.createElement('script');
                Array.from(bekleyen.attributes).forEach(function (ozellik) {
                    if (ozellik.name !== 'type' && ozellik.name !== 'data-cerez') betik.setAttribute(ozellik.name, ozellik.value);
                });
                betik.text = bekleyen.text;
                bekleyen.replaceWith(betik);
            });
        }
        window.addEventListener('cerez-kabul', bekleyenleriCalistir);
        document.addEventListener('DOMContentLoaded', function () {
            if (window.cerezIzni()) bekleyenleriCalistir();
        });
    })();
</script>
