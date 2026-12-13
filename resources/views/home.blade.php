<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citra Residence - Hunian Asri & Modern</title>
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        html {
            scroll-behavior: smooth;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e5e5e5;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 9999;
            width: 100%;
            background: #080f20;
            color: white;
            min-height: 65px;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .navbar nav a.active {
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            padding: 10px 16px;
            transition: all 0.3s ease;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            white-space: nowrap;
        }

        .logo span {
            color: #00baff;
        }

        .logo small {
            display: block;
            font-size: 9px;
            letter-spacing: 2px;
            color: #aaa;
            margin-top: 4px;
        }

        .navbar nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar nav a {
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
        }

        .survey {
            background: #008acb;
            color: white;
            padding: 12px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
        }

        /* HERO */
        .hero {
            min-height: 400px;
            background:
                linear-gradient(rgba(3, 10, 25, .65),
                                rgba(3, 10, 25, .75)),
                url('/images/perum.png') center/cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 50px 20px;
        }

        .hero h1 {
            font-size: clamp(38px, 7vw, 60px);
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .hero p {
            color: #80e8c6;
            font-size: clamp(18px, 3vw, 27px);
            font-style: italic;
            margin-bottom: 25px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .buttons a {
            padding: 12px 17px;
            border-radius: 8px;
            background: #087e5b;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .buttons a:nth-child(2) {
            background: white;
            color: #111827;
        }

        .buttons a:nth-child(3) {
            background: #111827;
            border: 1px solid #555;
        }

        .stats {
            background: #080f20;
            color: white;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            text-align: center;
            padding: 15px 10px;
        }

        .stats h2 {
            font-size: 22px;
            margin-bottom: 3px;
        }

        .stats p {
            color: #9caec5;
            font-size: 9px;
        }

        .stats .blue {
            color: #00baff;
        }

        .stats .green {
            color: #00d69b;
        }

        .stats .yellow {
            color: #ffc400;
        }

        .promo {
            background: #086449;
            color: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .promo small {
            color: #ffd43b;
            font-size: 10px;
            font-weight: bold;
        }

        .promo p {
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .promo a {
            background: #ffbd19;
            color: #172033;
            padding: 12px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .navbar {
                flex-wrap: wrap;
            }

            .navbar nav {
                width: 100%;
                flex-wrap: wrap;
                gap: 15px;
            }
        }

        @media (max-width: 550px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .promo {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero h1 {
                font-size: 35px;
            }
        }

/* SECTION KEUNGGULAN */
.keunggulan-section {
    padding: 80px 36px;
    background: #ffffff;
}

.keunggulan-container {
    max-width: 1200px;
    margin: 0 auto;
}

.keunggulan-header {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 55px;
    padding-bottom: 20px;
    margin-bottom: 38px;
    border-bottom: 1px solid #eeeeee;
}

.keunggulan-title span {
    display: block;
    color: #0784b5;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.keunggulan-title h2 {
    color: #171d2c;
    font-size: 30px;
    line-height: 1.15;
    font-weight: 800;
    margin: 0;
}

.keunggulan-header > p {
    color: #646b75;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

.keunggulan-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.keunggulan-card {
    background: #f8fafc;
    border: 1px solid #edf0f3;
    border-radius: 13px;
    padding: 23px 22px;
    min-height: 210px;
    transition: all 0.3s ease;
}

.keunggulan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
}

.keunggulan-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e3f4fc;
    border-radius: 10px;
    color: #087da9;
    font-size: 20px;
    margin-bottom: 17px;
}

.keunggulan-card h3 {
    color: #19202d;
    font-size: 16px;
    font-weight: 750;
    margin: 0 0 8px;
}

.keunggulan-card > p {
    color: #626a75;
    font-size: 12px;
    line-height: 1.65;
    margin: 0 0 13px;
}

.keunggulan-note {
    color: #159875;
    font-size: 10px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

@media (max-width: 768px) {
    .keunggulan-section {
        padding: 55px 20px;
    }

    .keunggulan-header {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .keunggulan-title h2 {
        font-size: 25px;
    }

    .keunggulan-grid {
        grid-template-columns: 1fr;
    }
}

/* SECTION SIMULASI KPR */
.kpr-section {
    background: #edf3f8;
    padding: 75px 36px;
}

.kpr-container {
    max-width: 1200px;
    margin: 0 auto;
}

.kpr-card {
    display: grid;
    grid-template-columns: 1.45fr 1fr;
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 30px rgba(20, 40, 60, 0.12);
}

.kpr-form {
    padding: 34px 32px;
}

.kpr-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 11px;
    border-radius: 20px;
    background: #e8f5fc;
    color: #087eae;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 12px;
}

.kpr-form h2 {
    color: #171d2c;
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 5px;
}

.kpr-description {
    color: #858b94;
    font-size: 12px;
    margin: 0 0 23px;
}

.kpr-field {
    margin-bottom: 20px;
}

.kpr-field label {
    display: block;
    color: #343b46;
    font-size: 10px;
    font-weight: 750;
    margin-bottom: 8px;
}

.kpr-field-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}

.kpr-field-heading label {
    margin: 0;
}

.kpr-field-heading > strong {
    color: #123b52;
    font-size: 11px;
}

.kpr-field-heading label strong {
    color: #0783b2;
}

.kpr-field select {
    width: 100%;
    height: 39px;
    padding: 0 12px;
    border: 1px solid #dce1e6;
    border-radius: 10px;
    outline: none;
    background: #ffffff;
    color: #333b47;
    font-family: inherit;
    font-size: 11px;
}

.kpr-field select:focus {
    border-color: #0783b2;
}

#dpSlider {
    width: 100%;
    accent-color: #0783b2;
    cursor: pointer;
}

.range-labels {
    display: flex;
    justify-content: space-between;
    color: #999fa7;
    font-size: 10px;
    margin-top: 8px;
}

.kpr-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 13px;
}

.kpr-divider {
    border-top: 1px solid #edf0f2;
    margin: 5px 0 20px;
}

.bank-partner > span {
    display: block;
    color: #9ba1aa;
    font-size: 9px;
    font-weight: 700;
    margin-bottom: 9px;
}

.bank-list {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

.bank-list span {
    background: #f1f4f7;
    color: #424b56;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
}

.kpr-result {
    background: linear-gradient(145deg, #07334e, #064365);
    color: #ffffff;
    padding: 34px 31px;
    display: flex;
    flex-direction: column;
}

.result-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #8ed8f0;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.result-heading i {
    font-size: 17px;
}

.result-divider {
    border-top: 1px solid rgba(255,255,255,0.15);
    margin: 13px 0 22px;
}

.installment-label {
    color: #c0d1dc;
    font-size: 10px;
    margin-bottom: 3px;
}

.installment-value {
    color: #ffffff;
    font-size: clamp(27px, 3vw, 39px);
    font-weight: 800;
    letter-spacing: 0.5px;
    line-height: 1.2;
}

.result-note {
    color: #9db4c3;
    font-size: 9px;
    margin: 4px 0 20px;
}

.result-details {
    background: rgba(255,255,255,0.11);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 13px 14px;
}

.result-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 7px 0;
    color: #c5d5df;
    font-size: 10px;
}

.result-row:not(:last-child) {
    border-bottom: 1px solid rgba(255,255,255,0.09);
}

.result-row strong {
    color: #ffffff;
    text-align: right;
    font-size: 10px;
}

.result-row .income-value {
    color: #f4df63;
}

.kpr-consultation {
    margin-top: auto;
    padding-top: 35px;
    text-align: center;
}

.kpr-consultation a {
    display: block;
    background: #0dbb88;
    color: #ffffff;
    text-decoration: none;
    padding: 13px 10px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
    transition: 0.3s;
}

.kpr-consultation a:hover {
    background: #079b70;
    transform: translateY(-2px);
}

.kpr-consultation p {
    color: #8daaba;
    font-size: 9px;
    margin: 10px 0 0;
}

/* RESPONSIVE TABLET DAN HP */
@media (max-width: 768px) {
    .kpr-section {
        padding: 45px 18px;
    }

    .kpr-card {
        grid-template-columns: 1fr;
    }

    .kpr-form,
    .kpr-result {
        padding: 27px 22px;
    }

    .kpr-options {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .installment-value {
        font-size: 32px;
    }

    .kpr-consultation {
        margin-top: 25px;
    }
}

/* SECTION TESTIMONI */
.testimoni-section {
    background: #ffffff;
    padding: 65px 36px 75px;
}

.testimoni-container {
    max-width: 1200px;
    margin: 0 auto;
}

/* HEADER */
.testimoni-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding-bottom: 17px;
    margin-bottom: 35px;
    border-bottom: 1px solid #eeeeee;
}

.testimoni-label {
    display: block;
    color: #0784b5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 7px;
}

.testimoni-header h2 {
    color: #171d2c;
    font-size: 25px;
    font-weight: 800;
    margin: 0;
}

.google-rating {
    display: flex;
    align-items: center;
    gap: 10px;
    white-space: nowrap;
}

.rating-stars,
.testimoni-stars {
    color: #f5ad19;
    letter-spacing: 1px;
}

.rating-stars {
    font-size: 16px;
}

.google-rating strong {
    color: #252b35;
    font-size: 11px;
    font-weight: 650;
}

/* GRID TESTIMONI */
.testimoni-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.testimoni-card {
    background: #fafbfc;
    border: 1px solid #e9edf1;
    border-radius: 13px;
    padding: 17px 17px 16px;
    display: flex;
    flex-direction: column;
    min-height: 198px;
    transition: all 0.3s ease;
}

.testimoni-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(0, 0, 0, 0.06);
}

.testimoni-stars {
    font-size: 14px;
    margin-bottom: 9px;
}

.testimoni-quote {
    color: #59616d;
    font-size: 11px;
    font-style: italic;
    line-height: 1.7;
    margin: 0 0 16px;
    flex: 1;
}

/* PROFIL PENGHUNI */
.testimoni-profile {
    display: flex;
    align-items: center;
    gap: 9px;
    border-top: 1px solid #e9edf1;
    padding-top: 11px;
}

.profile-avatar {
    width: 31px;
    height: 31px;
    min-width: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 9px;
    font-weight: 750;
    border-radius: 50%;
}

.avatar-blue {
    background: #087eaa;
}

.avatar-navy {
    background: #164d70;
}

.avatar-green {
    background: #078b6c;
}

.testimoni-profile h3 {
    color: #27303b;
    font-size: 11px;
    font-weight: 750;
    margin: 0 0 3px;
}

.testimoni-profile span {
    color: #9299a3;
    font-size: 9px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .testimoni-section {
        padding: 45px 20px;
    }

    .testimoni-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
    }

    .testimoni-header h2 {
        font-size: 22px;
    }

    .testimoni-grid {
        grid-template-columns: 1fr;
    }

    .testimoni-card {
        min-height: 180px;
    }
}

/* SECTION LOKASI & AKSESIBILITAS */
.lokasi-section {
    background: #f4f6fa;
    padding: 75px 36px;
}

.lokasi-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 0.85fr 1.15fr;
    align-items: center;
    gap: 35px;
}

.lokasi-label {
    display: inline-block;
    background: #e6f4fc;
    color: #0784b5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.8px;
    padding: 6px 11px;
    border-radius: 20px;
    margin-bottom: 13px;
}

.lokasi-content h2 {
    color: #171d2c;
    font-size: 28px;
    line-height: 1.15;
    font-weight: 800;
    margin: 0 0 12px;
}

.lokasi-description {
    color: #68717e;
    font-size: 12px;
    line-height: 1.65;
    margin: 0 0 20px;
}

.akses-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.akses-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #ffffff;
    border: 1px solid #edf0f3;
    border-radius: 11px;
    padding: 11px 12px;
    min-height: 58px;
    transition: all 0.3s ease;
}

.akses-card:hover {
    transform: translateX(4px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.akses-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e7f5fc;
    color: #087da9;
    border-radius: 8px;
    font-size: 15px;
}

.akses-info h3 {
    color: #222b37;
    font-size: 11px;
    font-weight: 750;
    margin: 0 0 3px;
}

.akses-info p {
    color: #8a929d;
    font-size: 9px;
    margin: 0;
    line-height: 1.5;
}

.lokasi-map {
    height: 345px;
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    background: #e8edf1;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

.lokasi-map iframe {
    width: 100%;
    height: 100%;
    display: block;
}

.map-info {
    position: absolute;
    left: 18px;
    bottom: 18px;
    width: min(285px, calc(100% - 36px));
    background: #ffffff;
    padding: 14px;
    border-radius: 11px;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.13);
}

.map-info-heading {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #26303c;
    font-size: 10px;
}

.map-info-heading i {
    color: #e45a60;
    font-size: 13px;
}

.map-info p {
    color: #737c87;
    font-size: 9px;
    line-height: 1.5;
    margin: 7px 0 10px;
}

.map-info a {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #087da9;
    text-decoration: none;
    font-size: 10px;
    font-weight: 750;
}

.map-info a:hover {
    color: #075c7d;
}

@media (max-width: 768px) {
    .lokasi-section {
        padding: 50px 20px;
    }

    .lokasi-container {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .lokasi-content h2 {
        font-size: 25px;
    }

    .lokasi-map {
        height: 320px;
    }
}

/* SECTION AJAKAN SURVEY */
.survey-section {
    background: #ffffff;
    padding: 50px 36px 65px;
}

.survey-container {
    max-width: 1200px;
    margin: 0 auto;
    min-height: 295px;
    padding: 45px 48px;
    border-radius: 20px;
    background: linear-gradient(110deg, #06263b 0%, #0b4563 100%);
    box-shadow: 0 15px 28px rgba(0, 0, 0, 0.13);

    display: grid;
    grid-template-columns: 1.5fr 0.8fr;
    align-items: center;
    gap: 35px;
}

.survey-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 11px;
    border-radius: 20px;
    background: rgba(81, 174, 218, 0.17);
    color: #a8e4fa;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.7px;
    margin-bottom: 15px;
}

.survey-content h2 {
    color: #ffffff;
    font-size: 36px;
    font-weight: 800;
    line-height: 1.05;
    margin: 0 0 12px;
}

.survey-content > p {
    max-width: 590px;
    color: #d0dce5;
    font-size: 12px;
    line-height: 1.65;
    margin: 0 0 18px;
}

.survey-benefits {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
}

.survey-benefits span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #e0eaf0;
    font-size: 10px;
}

.survey-benefits i {
    color: #f4d45e;
    font-size: 12px;
}

.survey-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
    max-width: 270px;
    justify-self: end;
}

.survey-whatsapp,
.survey-phone {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 40px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
    transition: all 0.3s ease;
}

.survey-whatsapp {
    background: #16c879;
    color: #ffffff;
}

.survey-whatsapp:hover {
    background: #0eae67;
    transform: translateY(-2px);
}

.survey-phone {
    background: rgba(255, 255, 255, 0.09);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #ffffff;
    font-weight: 600;
}

.survey-phone:hover {
    background: rgba(255, 255, 255, 0.16);
}

@media (max-width: 768px) {
    .survey-section {
        padding: 35px 20px 45px;
    }

    .survey-container {
        grid-template-columns: 1fr;
        padding: 30px 23px;
        gap: 25px;
    }

    .survey-content h2 {
        font-size: 27px;
    }

    .survey-content h2 br {
        display: none;
    }

    .survey-benefits {
        gap: 12px;
    }

    .survey-actions {
        max-width: 100%;
        justify-self: stretch;
    }
}

/* FOOTER CITRA RESIDENCE */
.footer-section {
    background: #062338;
    color: #ffffff;
    padding: 48px 36px 25px;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.1fr 1.15fr 1.15fr 1.1fr;
    gap: 35px;
    padding-bottom: 38px;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 17px;
}

.footer-logo-icon {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 9px;
    color: #ffffff;
    font-size: 17px;
}

.footer-logo h2 {
    color: #ffffff;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 3px;
}

.footer-logo span {
    color: #81b9d1;
    font-size: 8px;
    letter-spacing: 1px;
    font-weight: 700;
}

.footer-brand > p {
    color: #9aafbd;
    font-size: 10px;
    line-height: 1.7;
    margin: 0 0 17px;
}

.footer-social {
    display: flex;
    align-items: center;
    gap: 9px;
}

.footer-social a {
    width: 29px;
    height: 29px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.10);
    border-radius: 50%;
    text-decoration: none;
    font-size: 12px;
    transition: 0.3s;
}

.footer-social a:hover {
    background: #0c9bce;
    transform: translateY(-3px);
}

.footer-column h3 {
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.5px;
    margin: 5px 0 16px;
}

.footer-column p {
    color: #9aafbd;
    font-size: 10px;
    line-height: 1.7;
    margin: 0 0 10px;
}

.footer-column h4 {
    color: #63c9e9;
    font-size: 10px;
    font-weight: 700;
    margin: 13px 0 5px;
}

.footer-column > a {
    display: inline-block;
    color: #9aafbd;
    text-decoration: none;
    font-size: 10px;
    margin: -5px 0 10px;
}

.footer-column > a:hover {
    color: #ffffff;
}

.footer-column .contact-label {
    color: #d7e2e9;
    margin-bottom: 2px;
}

.footer-legality ul {
    list-style: none;
    padding: 0;
    margin: 10px 0 0;
}

.footer-legality li {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    color: #48d5b0;
    font-size: 10px;
    line-height: 1.5;
    margin-bottom: 7px;
}

.footer-legality li i {
    margin-top: 2px;
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    border-top: 1px solid rgba(255, 255, 255, 0.09);
    padding-top: 25px;
}

.footer-bottom > p {
    color: #8196a5;
    font-size: 10px;
    margin: 0;
}

.footer-links {
    display: flex;
    align-items: center;
    gap: 22px;
}

.footer-links a {
    color: #8196a5;
    text-decoration: none;
    font-size: 9px;
    transition: 0.3s;
}

.footer-links a:hover {
    color: #ffffff;
}

.floating-whatsapp {
    position: fixed;
    right: 22px;
    bottom: 20px;
    z-index: 999;
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #16ce70;
    color: #ffffff;
    text-decoration: none;
    font-size: 29px;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.25);
    transition: 0.3s;
}

.floating-whatsapp:hover {
    background: #0caf5b;
    transform: scale(1.08);
}

@media (max-width: 900px) {
    .footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

@media (max-width: 600px) {
    .footer-section {
        padding: 40px 22px 25px;
    }

    .footer-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .footer-bottom {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer-links {
        flex-wrap: wrap;
        gap: 15px;
    }

    .floating-whatsapp {
        width: 49px;
        height: 49px;
        right: 15px;
        bottom: 15px;
        font-size: 26px;
    }
}

</style>
</head>

<body>

    <header class="navbar">

        <div class="logo">
            CITRA <span>RESIDENCE</span>
            <small>HUNIAN ASRI & MODERN</small>
        </div>

        <nav>
            <a href="#beranda">BERANDA</a>
            <a href="#keunggulan">KAWASAN RUMAH</a>
            <a href="#simulasi-kpr">SIMULASI KPR</a>
            <a href="#testimoni">TESTIMONI</a>
            <a href="#lokasi">LOKASI</a>
            <a href="#survey">SURVEY LOKASI</a>
            <a href="#kontak">KONTAK</a>
        </nav>

        <a href="#survey" class="survey">SURVEY LOKASI</a>

    </header>

    <section class="hero" id="beranda">

        <div>
            <h1>CITRA RESIDENCE</h1>

            <p>Hunian Asri & Modern untuk Masa Depan Keluarga</p>

            <div class="buttons">
                <a href="#keunggulan">Pilih Tipe Rumah</a>
                <a href="#simulasi-kpr">Hitung Simulasi KPR</a>
                <a href="{{ asset('brosur-citra-residence.pdf') }}" download>
                    Unduh Brosur
                </a>
            </div>
        </div>

    </section>

    <section class="stats">

        <div>
            <h2>200+</h2>
            <p>UNIT TERHUNI AKTIF</p>
        </div>

        <div>
            <h2 class="blue">5HM</h2>
            <p>PECAH KAVLING</p>
        </div>

        <div>
            <h2 class="green">2.9%</h2>
            <p>SUKU BUNGA KPR MULAI</p>
        </div>

        <div>
            <h2 class="yellow">0 Menit</h2>
            <p>AKSES JALAN RAYA UTAMA</p>
        </div>

    </section>

    <section class="promo" id="promo">

        <div>
            <small>PROMO SPESIAL BULAN INI • SISA 8 UNIT</small>

            <p>
                DP 0%, Bebas Biaya BPHTB, AJB, Balik Nama +
                Bonus AC Tiap Kamar & Free Kanopi Carport
            </p>
        </div>

        <a href="#tipe">KLAIM PROMO SEKARANG →</a>

    </section>
   
<!-- SECTION KEUNGGULAN -->
<section class="keunggulan-section" id="keunggulan">
    <div class="keunggulan-container">

        <div class="keunggulan-header">
            <div class="keunggulan-title">
                <span>KAWASAN HUNIAN TERPADU</span>
                <h2>Mengapa Citra Residence Pilihan Terbaik?</h2>
            </div>

            <p>
                Perpaduan lingkungan hijau asri, infrastruktur row jalan lebar,
                legalitas lengkap, dan sistem satu gerbang yang menjamin
                kenyamanan tumbuh kembang keluarga.
            </p>
        </div>

        <div class="keunggulan-grid">

            <div class="keunggulan-card">
                <div class="keunggulan-icon">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>
                <h3>100% Kawasan Bebas Banjir</h3>
                <p>
                    Berada di dataran tinggi alami dengan jaringan drainase
                    tertutup dan biopori modern yang menjaga jalan perumahan
                    senantiasa kering.
                </p>
                <div class="keunggulan-note">
                    <i class="fa-regular fa-circle-check"></i>
                    Sistem resapan air ganda rapi
                </div>
            </div>

            <div class="keunggulan-card">
                <div class="keunggulan-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>One Gate System & CCTV 24 Jam</h3>
                <p>
                    Pintu masuk tunggal yang dijaga security terlatih,
                    portal otomatis barrier gate, dan rekaman kamera CCTV
                    pada setiap blok komplek.
                </p>
                <div class="keunggulan-note">
                    <i class="fa-regular fa-circle-check"></i>
                    Patroli rutin warga siang dan malam
                </div>
            </div>

            <div class="keunggulan-card">
                <div class="keunggulan-icon">
                    <i class="fa-solid fa-droplet"></i>
                </div>
                <h3>Air Bersih & Jernih Melimpah</h3>
                <p>
                    Sumber mata air pegunungan yang bening tanpa bau kaporit.
                    Setiap kavling telah terpasang instalasi sumur, pompa air
                    dan tangki toren.
                </p>
                <div class="keunggulan-note">
                    <i class="fa-regular fa-circle-check"></i>
                    Teruji bebas endapan & zat besi
                </div>
            </div>

            <div class="keunggulan-card">
                <div class="keunggulan-icon">
                    <i class="fa-solid fa-road"></i>
                </div>
                <h3>Row Jalan Lebar 7 - 8 Meter</h3>
                <p>
                    Jalan paving block presisi K-300 yang nyaman
                    bersimpangan dua mobil sekaligus saat menerima
                    tamu keluarga di hari raya.
                </p>
                <div class="keunggulan-note">
                    <i class="fa-regular fa-circle-check"></i>
                    Manuver parkir mudah dan leluasa
                </div>
            </div>

            <div class="keunggulan-card">
                <div class="keunggulan-icon">
                    <i class="fa-solid fa-tree"></i>
                </div>
                <h3>Lingkungan Ramah Anak & Asri</h3>
                <p>
                    Deretan pohon peneduh rindang, taman bermain terbuka,
                    serta udara segar pegunungan yang menyehatkan
                    anak-anak beraktivitas.
                </p>
                <div class="keunggulan-note">
                    <i class="fa-regular fa-circle-check"></i>
                    Komunitas rukun, tenang, dan bersahabat
                </div>
            </div>

            <div class="keunggulan-card">
                <div class="keunggulan-icon">
                    <i class="fa-solid fa-shield-heart"></i>
                </div>
                <h3>Legalitas Aman & Terjamin</h3>
                <p>
                    Sertifikat Hak Milik (SHM) dan Persetujuan Bangunan
                    Gedung (PBG) sudah pecah per bidang, siap langsung
                    balik nama ke pemilik.
                </p>
                <div class="keunggulan-note">
                    <i class="fa-regular fa-circle-check"></i>
                    Didukung bank rekanan BUMN & swasta
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECTION SIMULASI KPR -->
<section class="kpr-section" id="simulasi-kpr">
    <div class="kpr-container">

        <div class="kpr-card">

            <div class="kpr-form">

                <div class="kpr-label">
                    <i class="fa-solid fa-calculator"></i>
                    KALKULATOR KPR (KREDIT PEMILIKAN RUMAH) ONLINE
                </div>

                <h2>Simulasi Angsuran Rumah</h2>
                <p class="kpr-description">
                    Hitung estimasi cicilan per bulan sesuai kemampuan finansial keluarga anda.
                </p>

                <div class="kpr-field">
                    <div class="kpr-field-heading">
                        <label for="unitRumah">PILIHAN UNIT</label>
                        <strong id="hargaUnitText">Rp 395.000.000</strong>
                    </div>

                    <select id="unitRumah">
                        <option value="395000000">Tipe 45/84 Harmoni Series - Rp 395.000.000</option>
                        <option value="450000000">Tipe 50/90 Premium Series - Rp 450.000.000</option>
                        <option value="525000000">Tipe 60/100 Family Series - Rp 525.000.000</option>
                    </select>
                </div>

                <div class="kpr-field">
                    <div class="kpr-field-heading">
                        <label for="dpSlider">UANG MUKA (DP): <strong id="dpPersen">10%</strong></label>
                        <strong id="dpNominal">Rp 39.500.000</strong>
                    </div>

                    <input type="range" id="dpSlider" min="0" max="30" step="10" value="10">

                    <div class="range-labels">
                        <span>0%</span>
                        <span>10%</span>
                        <span>20%</span>
                        <span>30%</span>
                    </div>
                </div>

                <div class="kpr-options">

                    <div class="kpr-field">
                        <label for="tenor">JANGKA WAKTU (TENOR)</label>
                        <select id="tenor">
                            <option value="10">10 Tahun (120 Bulan)</option>
                            <option value="15">15 Tahun (180 Bulan)</option>
                            <option value="20" selected>20 Tahun (240 Bulan)</option>
                            <option value="25">25 Tahun (300 Bulan)</option>
                        </select>
                    </div>

                    <div class="kpr-field">
                        <label for="bunga">SUKU BUNGA KPR</label>
                        <select id="bunga">
                            <option value="4.5">4.5% p.a (Promo Fixed 3 Th)</option>
                            <option value="5.5">5.5% p.a</option>
                            <option value="7">7% p.a</option>
                            <option value="8.5">8.5% p.a</option>
                        </select>
                    </div>

                </div>

                <div class="kpr-divider"></div>

                <div class="bank-partner">
                    <span>KERJASAMA BANK REKANAN:</span>
                    <div class="bank-list">
                        <span>BTN</span>
                        <span>Mandiri</span>
                        <span>BRI</span>
                        <span>BCA</span>
                        <span>BSI (Syariah)</span>
                    </div>
                </div>

            </div>

            <div class="kpr-result">

                <div class="result-heading">
                    <span>ESTIMASI CICILAN</span>
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </div>

                <div class="result-divider"></div>

                <div class="installment-label">ANGSURAN PER BULAN</div>
                <div class="installment-value" id="angsuran">Rp 2.249.069</div>

                <p class="result-note">
                    *Perhitungan estimasi flat, belum termasuk asuransi.
                </p>

                <div class="result-details">

                    <div class="result-row">
                        <span>Plafon Pinjaman:</span>
                        <strong id="plafon">Rp 355.500.000</strong>
                    </div>

                    <div class="result-row">
                        <span>Tenor Dipilih:</span>
                        <strong id="tenorHasil">20 Tahun</strong>
                    </div>

                    <div class="result-row">
                        <span>Estimasi Minimal Income:</span>
                        <strong class="income-value" id="income">Rp 5.622.672/bln</strong>
                    </div>

                </div>

                <div class="kpr-consultation">
                    <a href="https://wa.me/6285865447232?text=Halo%20Citra%20Residence%2C%20saya%20ingin%20konsultasi%20KPR."
                       target="_blank" rel="noopener">
                        KONSULTASI KPR GRATIS VIA WHATSAPP
                    </a>

                    <p>
                        Advisor Citra Residence siap mendampingi berkas hingga disetujui 100%.
                    </p>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- SECTION TESTIMONI -->
<section class="testimoni-section" id="testimoni">
    <div class="testimoni-container">

        <div class="testimoni-header">
            <div>
                <span class="testimoni-label">TESTIMONI NYATA</span>
                <h2>Kisah Bahagia Penghuni Citra Residence</h2>
            </div>

            <div class="google-rating">
                <span class="rating-stars">★★★★★</span>
                <strong>4.9 / 5.0 Google Reviews</strong>
            </div>
        </div>

        <div class="testimoni-grid">

            <div class="testimoni-card">
                <div class="testimoni-stars">★★★★★</div>

                <p class="testimoni-quote">
                    "Paling tenang saat anak-anak main sepeda di jalan depan rumah.
                    Karena sistem satu pintu dengan gerbang aman, saya dan istri
                    tidak pernah khawatir. Udaranya juga masih segar sekali."
                </p>

                <div class="testimoni-profile">
                    <div class="profile-avatar avatar-blue">BW</div>

                    <div>
                        <h3>Bambang Wicaksono</h3>
                        <span>Penghuni Blok B3 - Harmoni Series</span>
                    </div>
                </div>
            </div>

            <div class="testimoni-card">
                <div class="testimoni-stars">★★★★★</div>

                <p class="testimoni-quote">
                    "Dulu ragu beli rumah pertama, tapi dibantu pengurusan KPR
                    oleh tim marketing Citra Residence sangat ramah dan transparan.
                    SHM sudah saya terima atas nama sendiri. Bangunan kokoh
                    bata merah!"
                </p>

                <div class="testimoni-profile">
                    <div class="profile-avatar avatar-navy">RD</div>

                    <div>
                        <h3>dr. Ratna Dewi</h3>
                        <span>Penghuni Blok A1 - Grand Citra</span>
                    </div>
                </div>
            </div>

            <div class="testimoni-card">
                <div class="testimoni-stars">★★★★★</div>

                <p class="testimoni-quote">
                    "Air tanahnya jernih banget, deras dan tidak berbau sama sekali.
                    Bebas banjir beneran terbukti waktu musim hujan besar kemarin
                    tetangga komplek lain banjir, di sini jalan tetap kering mulus."
                </p>

                <div class="testimoni-profile">
                    <div class="profile-avatar avatar-green">HN</div>

                    <div>
                        <h3>Hendri Nugroho</h3>
                        <span>Penghuni Blok C7 - Asri Series</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION LOKASI & AKSESIBILITAS -->
<section class="lokasi-section" id="lokasi">
    <div class="lokasi-container">

        <div class="lokasi-content">

            <span class="lokasi-label">LOKASI & AKSESIBILITAS</span>

            <h2>Konektivitas Cepat Menuju Segala Kebutuhan</h2>

            <p class="lokasi-description">
                Terletak tepat di jalur penghubung strategis, memudahkan
                mobilitas harian menuju pusat perkantoran, pusat belanja,
                dan fasilitas kesehatan.
            </p>

            <div class="akses-list">

                <div class="akses-card">
                    <div class="akses-icon">
                        <i class="fa-solid fa-car"></i>
                    </div>
                    <div class="akses-info">
                        <h3>5 Menit ke Gerbang Tol</h3>
                        <p>Akses bebas hambatan ke pusat kota dan bandara</p>
                    </div>
                </div>

                <div class="akses-card">
                    <div class="akses-icon">
                        <i class="fa-solid fa-train-subway"></i>
                    </div>
                    <div class="akses-info">
                        <h3>10 Menit ke Stasiun Komuter</h3>
                        <p>Kemudahan transportasi publik terintegrasi</p>
                    </div>
                </div>

                <div class="akses-card">
                    <div class="akses-icon">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                    <div class="akses-info">
                        <h3>7 Menit ke Rumah Sakit Tipe A</h3>
                        <p>Layanan IGD 24 jam dan dokter spesialis</p>
                    </div>
                </div>

                <div class="akses-card">
                    <div class="akses-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="akses-info">
                        <h3>Sekolah & Kampus Unggulan</h3>
                        <p>Radius 2-4 km untuk TK, SD, SMP, SMA Negeri & Swasta</p>
                    </div>
                </div>

            </div>
        </div>

        <div class="lokasi-map">

            <iframe
                src="https://www.google.com/maps?q=Perumahan+Citra+Residence+Cilacap&output=embed"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <div class="map-info">
                <div class="map-info-heading">
                    <i class="fa-solid fa-location-dot"></i>
                    <strong>Perumahan Citra Residence Cilacap</strong>
                </div>

                <p>
                    Jl. Rinjani Buka Setiap Hari 08.30 - 18.00 WIB Tutup Hari Kiamat
                </p>

                <a
                    href="https://www.google.com/maps/search/?api=1&query=Perumahan+Citra+Residence+Cilacap"
                    target="_blank"
                    rel="noopener">
                    Petunjuk Arah Google Maps
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>

    </div>
</section>

<!-- SECTION AJAKAN SURVEY LOKASI -->
<section class="survey-section" id="survey">
    <div class="survey-container">

        <div class="survey-content">

            <span class="survey-label">
                <i class="fa-regular fa-calendar-check"></i>
                SURVEY LOKASI BEBAS BIAYA
            </span>

            <h2>
                Rencanakan Kunjungan Show<br>
                Unit Hari Ini
            </h2>

            <p>
                Rasakan langsung udara sejuk asri, kualitas material kokoh bata merah,
                dan tata ruang rumah contoh kami. Konsultan perumahan kami siap
                menyambut keluarga anda dengan hangat.
            </p>

            <div class="survey-benefits">
                <span>
                    <i class="fa-solid fa-mug-hot"></i>
                    Free Welcome Drink
                </span>

                <span>
                    <i class="fa-solid fa-square-parking"></i>
                    Area Parkir Luas
                </span>

                <span>
                    <i class="fa-solid fa-certificate"></i>
                    Konsultasi Berkas SHM
                </span>
            </div>

        </div>

        <div class="survey-actions">

            <a
                href="https://wa.me/6285865447232?text=Halo%20Citra%20Residence%2C%20saya%20ingin%20menjadwalkan%20survey%20lokasi."
                class="survey-whatsapp"
                target="_blank"
                rel="noopener">

                <i class="fa-regular fa-calendar-check"></i>
                JADWALKAN SURVEY VIA WA
            </a>

            <a href="tel:+6285865447232" class="survey-phone">
                <i class="fa-solid fa-phone"></i>
                Telepon: (021) 8901-2345
            </a>

        </div>

    </div>
</section>

<!-- FOOTER CITRA RESIDENCE -->
<footer class="footer-section" id="kontak">
    <div class="footer-container">

        <div class="footer-grid">

            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="footer-logo-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <div>
                        <h2>CITRA RESIDENCE</h2>
                        <span>HARMONI MODERN</span>
                    </div>
                </div>

                <p>
                    Kawasan pemukiman terpadu dengan standar arsitektur tropis modern,
                    legalitas SHM per kavling, dan lingkungan hijau terawat demi
                    masa depan keluarga harmonis.
                </p>

                <div class="footer-social">
                    <a href="#" aria-label="Facebook">
                        <i class="fa-brands fa-facebook"></i>
                    </a>

                    <a href="mailto:sales@citraresidence.co.id" aria-label="Email">
                        <i class="fa-regular fa-envelope"></i>
                    </a>

                    <a href="#" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div class="footer-column">
                <h3>MARKETING GALLERY</h3>

                <p>
                    Jl. Rinjani Perumahan Citra Residence,
                    Sidanegara Cilacap Tengah 53223
                </p>

                <h4>Jam Layanan Kantor:</h4>

                <p>
                    Senin - Minggu: 08.30 - 18.00 WIB<br>
                    Tutup Hari Kiamat
                </p>
            </div>

            <div class="footer-column">
                <h3>KONTAK PEMASARAN</h3>

                <p class="contact-label">WhatsApp Hotline:</p>
                <a href="https://wa.me/6285865447232" target="_blank" rel="noopener">
                    +62 858-6544-7232
                </a>

                <p class="contact-label">Telepon Kantor:</p>
                <a href="tel:+6285865447232">
                    (021) 8901-2345
                </a>

                <p class="contact-label">Email Resmi:</p>
                <a href="mailto:sales@citraresidence.co.id">
                    sales@citraresidence.co.id
                </a>
            </div>

            <div class="footer-column footer-legality">
                <h3>LEGALITAS & IZIN</h3>

                <p>
                    Kepemilikan legal aman, jelas, dan siap balik nama
                    untuk investasi aman jangka panjang.
                </p>

                <ul>
                    <li>
                        <i class="fa-regular fa-circle-check"></i>
                        Sertifikat Hak Milik (SHM) Per Kavling
                    </li>

                    <li>
                        <i class="fa-regular fa-circle-check"></i>
                        PBG / IMB Pecah Per Unit
                    </li>

                    <li>
                        <i class="fa-regular fa-circle-check"></i>
                        Kerjasama Bank BUMN & Swasta
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">

            <p>
                © 2026 Citra Residence. Seluruh hak cipta dilindungi undang-undang.
            </p>

            <div class="footer-links">
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat & Ketentuan</a>
                <a href="#">Transparansi</a>
            </div>

        </div>

    </div>
</footer>

<a
    href="https://wa.me/6285865447232?text=Halo%20Citra%20Residence%2C%20saya%20ingin%20bertanya%20tentang%20perumahan."
    class="floating-whatsapp"
    target="_blank"
    rel="noopener"
    aria-label="Hubungi Citra Residence melalui WhatsApp">

    <i class="fa-brands fa-whatsapp"></i>
</a>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const unitRumah = document.getElementById('unitRumah');
    const dpSlider = document.getElementById('dpSlider');
    const tenor = document.getElementById('tenor');
    const bunga = document.getElementById('bunga');

    const formatRupiah = (angka) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(Math.round(angka));
    };

    function hitungKPR() {
        const harga = Number(unitRumah.value);
        const dpPersen = Number(dpSlider.value);
        const tenorTahun = Number(tenor.value);
        const bungaTahunan = Number(bunga.value);

        const dp = harga * dpPersen / 100;
        const plafon = harga - dp;

        const jumlahBulan = tenorTahun * 12;
        const bungaBulanan = bungaTahunan / 100 / 12;

        let angsuran;

        if (bungaBulanan === 0) {
            angsuran = plafon / jumlahBulan;
        } else {
            angsuran = plafon * bungaBulanan /
                (1 - Math.pow(1 + bungaBulanan, -jumlahBulan));
        }

        const income = angsuran / 0.4;

        document.getElementById('hargaUnitText').textContent =
            formatRupiah(harga);

        document.getElementById('dpPersen').textContent =
            dpPersen + '%';

        document.getElementById('dpNominal').textContent =
            formatRupiah(dp);

        document.getElementById('plafon').textContent =
            formatRupiah(plafon);

        document.getElementById('angsuran').textContent =
            formatRupiah(angsuran);

        document.getElementById('tenorHasil').textContent =
            tenorTahun + ' Tahun';

        document.getElementById('income').textContent =
            formatRupiah(income) + '/bln';
    }

    unitRumah.addEventListener('change', hitungKPR);
    dpSlider.addEventListener('input', hitungKPR);
    tenor.addEventListener('change', hitungKPR);
    bunga.addEventListener('change', hitungKPR);

    hitungKPR();

const navLinks = document.querySelectorAll(
    '.navbar nav a[href^="#"]'
);

function updateActiveMenu() {
    let currentSection = "";

    const sampaiBawah =
        window.innerHeight + window.scrollY >=
        document.documentElement.scrollHeight - 5;

    if (sampaiBawah) {
        currentSection = "kontak";
    } else {
        navLinks.forEach(link => {
            const section = document.querySelector(
                link.getAttribute("href")
            );

            if (section && window.scrollY >= section.offsetTop - 150) {
                currentSection = section.id;
            }
        });
    }

    navLinks.forEach(link => {
        link.classList.toggle(
            "active",
            link.getAttribute("href") === "#" + currentSection
        );
    });
}

window.addEventListener("scroll", updateActiveMenu);
updateActiveMenu();
});
</script>
</body>
</html>