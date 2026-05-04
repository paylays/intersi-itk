<script setup>
import { Head, Link } from "@inertiajs/vue3";
</script>

<template>
    <Head title="Page Not Found" />

    <div class="error-page-container">
        <!-- Background Elements (Clouds & shapes) -->
        <div class="cloud cloud-1"></div>
        <div class="cloud cloud-2"></div>
        <div class="bg-circle"></div>

        <div class="content-wrapper text-center">
            <!-- 3D Animated Robot Icon -->
            <div class="robot-container mb-4">
                <svg
                    width="220"
                    height="220"
                    viewBox="0 0 200 200"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    class="floating-robot"
                >
                    <!-- Shadow (Lebih tipis untuk background terang) -->
                    <ellipse
                        cx="100"
                        cy="180"
                        rx="50"
                        ry="8"
                        fill="#a5b4fc"
                        fill-opacity="0.5"
                        class="shadow-pulse"
                    />

                    <!-- Robot Body -->
                    <rect
                        x="60"
                        y="80"
                        width="80"
                        height="70"
                        rx="15"
                        fill="#6366F1"
                        stroke="#4338CA"
                        stroke-width="4"
                    />
                    <rect
                        x="75"
                        y="95"
                        width="50"
                        height="40"
                        rx="5"
                        fill="#312e81"
                    />
                    <!-- Screen Darker -->

                    <!-- Heartbeat Line -->
                    <path
                        d="M80 115 H90 L95 105 L105 125 L110 115 H120"
                        stroke="#4ADE80"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="heartbeat"
                    />

                    <!-- Robot Head -->
                    <path
                        d="M60 70 C60 50 80 40 100 40 C120 40 140 50 140 70 L140 85 H60 L60 70 Z"
                        fill="#818CF8"
                        stroke="#4338CA"
                        stroke-width="4"
                    />

                    <!-- Eyes -->
                    <circle
                        cx="85"
                        cy="65"
                        r="6"
                        fill="white"
                        class="eye-blink"
                    />
                    <circle
                        cx="115"
                        cy="65"
                        r="6"
                        fill="white"
                        class="eye-blink"
                    />

                    <!-- Antenna -->
                    <line
                        x1="100"
                        y1="40"
                        x2="100"
                        y2="20"
                        stroke="#4338CA"
                        stroke-width="4"
                    />
                    <circle
                        cx="100"
                        cy="15"
                        r="5"
                        fill="#F43F5E"
                        class="antenna-pulse"
                    />

                    <!-- Arms -->
                    <path
                        d="M45 100 C30 100 30 130 60 120"
                        stroke="#4338CA"
                        stroke-width="8"
                        stroke-linecap="round"
                    />
                    <path
                        d="M155 100 C170 100 170 130 140 120"
                        stroke="#4338CA"
                        stroke-width="8"
                        stroke-linecap="round"
                    />
                </svg>
            </div>

            <!-- Text Content (Warna Gelap) -->
            <h1
                class="display-1 fw-bold text-primary mb-0"
                style="text-shadow: 2px 2px 0px rgba(255, 255, 255, 0.5)"
            >
                404
            </h1>
            <h3 class="h2 text-dark mb-3 fw-bold">Oops! Tersesat di Awan?</h3>
            <p class="text-secondary mb-5 fs-5">
                Halaman yang kamu cari sepertinya sedang liburan.<br />Yuk,
                kembali ke markas utama.
            </p>

            <!-- Action Button -->
            <Link href="/dashboard" class="btn-3d">
                <span class="icon">🏠</span>
                Kembali ke Dashboard
            </Link>
        </div>
    </div>
</template>

<style scoped>
/* --- CONTAINER & BACKGROUND (TERANG) --- */
.error-page-container {
    position: relative;
    width: 100%;
    height: 100vh;
    /* Gradasi Langit Biru Muda ke Putih */
    background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: "Poppins", sans-serif;
}

/* Background Circle Decoration */
.bg-circle {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 600px;
    height: 600px;
    background-color: white;
    border-radius: 50%;
    opacity: 0.4;
    filter: blur(50px);
    z-index: 1;
}

/* Cloud Animations */
.cloud {
    position: absolute;
    background: white;
    border-radius: 50px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    opacity: 0.8;
    z-index: 2;
}
.cloud::after {
    content: "";
    position: absolute;
    background: white;
    border-radius: 50%;
}

.cloud-1 {
    width: 120px;
    height: 40px;
    top: 20%;
    left: 10%;
    animation: floatCloud 25s infinite linear;
}
.cloud-1::after {
    width: 50px;
    height: 50px;
    top: -25px;
    left: 20px;
}

.cloud-2 {
    width: 180px;
    height: 60px;
    bottom: 30%;
    right: 10%;
    animation: floatCloud 35s infinite linear reverse;
}
.cloud-2::after {
    width: 70px;
    height: 70px;
    top: -35px;
    left: 40px;
}

@keyframes floatCloud {
    0% {
        transform: translateX(0);
    }
    50% {
        transform: translateX(50px);
    }
    100% {
        transform: translateX(0);
    }
}

.content-wrapper {
    position: relative;
    z-index: 10;
}

/* --- ROBOT ANIMATIONS --- */
.floating-robot {
    animation: float 4s ease-in-out infinite;
    /* Drop shadow disesuaikan untuk background terang */
    filter: drop-shadow(0 15px 25px rgba(99, 102, 241, 0.25));
}
@keyframes float {
    0%,
    100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(2deg);
    }
}

.shadow-pulse {
    animation: shadowScale 4s ease-in-out infinite;
    transform-origin: center;
}
@keyframes shadowScale {
    0%,
    100% {
        transform: scale(1);
        opacity: 0.5;
    }
    50% {
        transform: scale(0.7);
        opacity: 0.3;
    }
}

.heartbeat {
    stroke-dasharray: 50;
    stroke-dashoffset: 50;
    animation: dash 2s linear infinite;
}
@keyframes dash {
    to {
        stroke-dashoffset: 0;
    }
}

.eye-blink {
    animation: blink 4s infinite;
    transform-origin: center;
}
@keyframes blink {
    0%,
    96%,
    100% {
        transform: scaleY(1);
    }
    98% {
        transform: scaleY(0.1);
    }
}

.antenna-pulse {
    animation: glow 1.5s infinite alternate;
}
@keyframes glow {
    from {
        fill: #f43f5e;
    }
    to {
        fill: #ff8095;
    }
}

/* --- 3D BUTTON STYLE --- */
.btn-3d {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 30px;
    /* Warna Tombol Tetap Biru agar kontras */
    background: linear-gradient(to bottom, #6366f1, #4f46e5);
    color: white;
    font-weight: 600;
    text-decoration: none;
    border-radius: 50px;
    border-bottom: 4px solid #3730a3;
    transition: all 0.1s;
    box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
}
.btn-3d:active {
    transform: translateY(3px);
    border-bottom: 1px solid #3730a3;
    box-shadow: 0 2px 10px rgba(99, 102, 241, 0.3);
}
.btn-3d:hover {
    filter: brightness(110%);
    color: white;
}
.btn-3d .icon {
    font-size: 1.2rem;
}
</style>
