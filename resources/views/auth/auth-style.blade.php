<style>
    * {
        box-sizing: border-box;
    }

    .auth-page {
        min-height: 100vh;
        background: #020617;
        color: white;
        position: relative;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }

    .auth-bg {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 10% 20%, rgba(22, 163, 74, .35), transparent 28%),
            radial-gradient(circle at 90% 90%, rgba(132, 204, 22, .28), transparent 25%),
            linear-gradient(135deg, #020617 0%, #06140c 45%, #020617 100%);
    }

    .auth-glow {
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        filter: blur(90px);
        opacity: .55;
    }

    .auth-glow-left {
        left: -160px;
        top: 120px;
        background: #16a34a;
    }

    .auth-glow-right {
        right: -140px;
        bottom: -100px;
        background: #22c55e;
    }

    .auth-container {
        position: relative;
        z-index: 2;
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1fr 560px;
        gap: 70px;
        align-items: center;
        padding: 70px 90px;
    }

    .auth-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 24px;
        border-radius: 999px;
        background: rgba(34, 197, 94, .10);
        border: 1px solid rgba(134, 239, 172, .25);
        color: #bbf7d0;
        font-weight: 900;
        margin-bottom: 48px;
        box-shadow: 0 0 25px rgba(34, 197, 94, .12);
    }

    .auth-badge span {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #84cc16;
        box-shadow: 0 0 16px #84cc16;
    }

    .auth-left h1 {
        font-size: 72px;
        line-height: 1.08;
        font-weight: 1000;
        margin: 0 0 35px;
        letter-spacing: -3px;
    }

    .auth-left h1 strong {
        color: transparent;
        background: linear-gradient(135deg, #86efac, #22c55e, #84cc16);
        -webkit-background-clip: text;
        background-clip: text;
    }

    .auth-desc {
        max-width: 610px;
        font-size: 22px;
        line-height: 1.6;
        color: #d1d5db;
        margin-bottom: 38px;
    }

    .auth-feature {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 26px;
    }

    .auth-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        border: 2px solid #22c55e;
        color: #86efac;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        box-shadow: 0 0 25px rgba(34, 197, 94, .20);
    }

    .auth-feature h4 {
        font-size: 18px;
        font-weight: 900;
        margin: 0 0 5px;
    }

    .auth-feature p {
        margin: 0;
        color: #a3a3a3;
    }

    .auth-card {
        background: linear-gradient(180deg, rgba(15, 23, 42, .92), rgba(3, 10, 8, .90));
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 34px;
        padding: 48px;
        backdrop-filter: blur(18px);
        box-shadow:
            0 35px 90px rgba(0, 0, 0, .45),
            inset 0 0 0 1px rgba(255,255,255,.03);
    }

    .auth-logo {
        width: 96px;
        height: 96px;
        margin: 0 auto 32px;
        border-radius: 26px;
        background: linear-gradient(135deg, #16a34a, #84cc16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 44px;
        font-weight: 1000;
        color: white;
        box-shadow: 0 18px 40px rgba(34, 197, 94, .35);
    }

    .auth-card h2 {
        font-size: 34px;
        line-height: 1.2;
        text-align: center;
        font-weight: 1000;
        margin: 0 0 10px;
    }

    .auth-card h2 span {
        color: #7ed957;
    }

    .auth-subtitle {
        text-align: center;
        color: #9ca3af;
        font-size: 18px;
        margin-bottom: 36px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        font-weight: 900;
        margin-bottom: 10px;
        color: #e5e7eb;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        background: #030712;
        color: white;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 18px;
        padding: 17px 20px;
        font-size: 16px;
        outline: none;
        transition: .2s;
    }

    .form-group input::placeholder {
        color: #6b7280;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .18), 0 0 24px rgba(34, 197, 94, .25);
    }

    .auth-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .remember {
        color: #a3a3a3;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .remember input {
        width: 16px;
        height: 16px;
    }

    .agree {
        margin-bottom: 24px;
    }

    .agree a {
        color: #7ed957;
        font-weight: 900;
        text-decoration: none;
    }

    .auth-button {
        width: 100%;
        border: none;
        border-radius: 18px;
        padding: 18px;
        font-size: 18px;
        font-weight: 1000;
        color: white;
        background: linear-gradient(135deg, #84cc16, #22c55e, #16a34a);
        box-shadow: 0 18px 42px rgba(34, 197, 94, .35);
        cursor: pointer;
        transition: .2s;
    }

    .auth-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 24px 52px rgba(34, 197, 94, .45);
    }

    .auth-divider {
        margin: 28px 0;
        display: flex;
        align-items: center;
        gap: 14px;
        color: #9ca3af;
    }

    .auth-divider span {
        flex: 1;
        height: 1px;
        background: rgba(255,255,255,.10);
    }

    .google-button {
        width: 100%;
        border: 1px solid rgba(255,255,255,.18);
        background: transparent;
        color: white;
        padding: 17px;
        border-radius: 16px;
        font-size: 16px;
        font-weight: 900;
        cursor: pointer;
    }

    .google-button span {
        color: #22c55e;
        font-weight: 1000;
        margin-right: 10px;
    }

    .auth-bottom {
        text-align: center;
        color: #9ca3af;
        margin-top: 30px;
    }

    .auth-bottom a {
        color: #7ed957;
        font-weight: 1000;
        text-decoration: none;
    }

    @media (max-width: 1000px) {
        .auth-container {
            grid-template-columns: 1fr;
            padding: 40px 22px;
        }

        .auth-left h1 {
            font-size: 50px;
        }

        .auth-card {
            padding: 30px;
        }
    }
</style>