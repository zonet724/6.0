<?php
$proxy_product = null;
if (!empty($product_details['img1'])) {
    $proxy_product = $product_details;
} elseif (isset($this->db)) {
    $this->db->reset_query();
    $this->db->where('is_show', 1);
    $this->db->where('img1 IS NOT NULL', null, false);
    $this->db->where('img1 !=', '');
    $this->db->order_by('id', 'asc');
    $this->db->limit(1);
    $query = $this->db->get('tbl_product');
    $proxy_product = $query ? $query->row_array() : null;
}

$proxy_img = !empty($proxy_product['img1']) ? $proxy_product['img1'] : base_url('assets/images/bb1.jpg');
$proxy_alt = !empty($proxy_product['name']) ? $proxy_product['name'] : 'Featured Product';
$fallback_img = base_url('assets/images/bb1.jpg');
?>
<style>
    #proxy-gate {
        border: none;
        padding: 0;
        margin: auto;
        width: min(92vw, 380px);
        max-width: 380px;
        max-height: 92dvh;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 24px 60px rgba(87, 13, 72, 0.22), 0 4px 16px rgba(0, 0, 0, 0.08);
        overflow-y: auto;
        font-family: inherit;
    }

    #proxy-gate[open] {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    #proxy-gate:modal {
        overscroll-behavior: contain;
    }

    #proxy-gate::backdrop {
        overflow: hidden;
        overscroll-behavior: contain;
        background: linear-gradient(160deg, #fdf7fc 0%, #f3e6f5 100%);
    }

    .proxy-gate-inner {
        width: 100%;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
        box-sizing: border-box;
    }

    .proxy-img-wrap {
        width: 100%;
        background: #fafafa;
        border: 1px solid #efe7f2;
        border-radius: 14px;
        padding: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }

    .proxy-product-img {
        width: 100%;
        max-width: 280px;
        height: 260px;
        object-fit: contain;
        display: block;
    }

    .proxy-continue-btn {
        width: 100%;
        background: #9f2089;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 14px 20px;
        font-size: 16px;
        font-weight: 700;
        letter-spacing: 0.01em;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.1s ease;
        box-shadow: 0 6px 18px rgba(159, 32, 137, 0.28);
    }

    .proxy-continue-btn:hover,
    .proxy-continue-btn:focus-visible {
        background: #7d176c;
        outline: 2px solid #570d48;
        outline-offset: 2px;
    }

    .proxy-continue-btn:active {
        transform: scale(0.99);
    }
</style>

<dialog id="proxy-gate" closedby="none" aria-label="Continue to Site">
    <div class="proxy-gate-inner">
        <div class="proxy-img-wrap">
            <img
                src="<?= htmlspecialchars($proxy_img, ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?= htmlspecialchars($proxy_alt, ENT_QUOTES, 'UTF-8'); ?>"
                class="proxy-product-img"
                width="280"
                height="260"
                fetchpriority="high"
                onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallback_img, ENT_QUOTES, 'UTF-8'); ?>';"
            >
        </div>

        <button type="button" id="proxy-continue-btn" class="proxy-continue-btn" autofocus>
            Continue to Site
        </button>
    </div>
</dialog>

<script>
    (function () {
        var gate = document.getElementById('proxy-gate');
        var btn = document.getElementById('proxy-continue-btn');
        if (!gate || !btn) {
            return;
        }

        function isPageReload() {
            try {
                if (window.performance && typeof window.performance.getEntriesByType === 'function') {
                    var navEntries = window.performance.getEntriesByType('navigation');
                    if (navEntries && navEntries.length > 0 && navEntries[0].type === 'reload') {
                        return true;
                    }
                }
                if (window.performance && window.performance.navigation) {
                    return window.performance.navigation.type === 1;
                }
            } catch (err) {}
            return false;
        }

        function shouldShowProxyGate() {
            var reloaded = isPageReload();
            var externalEntry = false;
            try {
                externalEntry = Boolean(document.referrer && document.referrer.indexOf(window.location.origin) !== 0);
            } catch (err) {}

            try {
                if (reloaded || externalEntry) {
                    window.sessionStorage.removeItem('proxy_accepted');
                    return true;
                }
                return window.sessionStorage.getItem('proxy_accepted') !== '1';
            } catch (err) {
                return true;
            }
        }

        gate.addEventListener('cancel', function (e) {
            e.preventDefault();
        });

        btn.addEventListener('click', function () {
            try {
                window.sessionStorage.setItem('proxy_accepted', '1');
            } catch (err) {}
            if (typeof gate.close === 'function') {
                gate.close();
            } else {
                gate.removeAttribute('open');
            }
        });

        if (shouldShowProxyGate()) {
            if (typeof gate.showModal === 'function') {
                gate.showModal();
            } else {
                gate.setAttribute('open', 'open');
            }
        }
    })();
</script>
