<!------------------ FULL SCREEN ABOUT SECTION START ------------------>
<section class="about-fullscreen">
    <div class="about-wrapper">
        <div class="about-image">
            <img src="https://media3.giphy.com/media/v1.Y2lkPTZjMDliOTUyajEzNzAwOWY5azFrNXBiemJ2MG0zZ245ZmFsMmhyMjB5OTl0eDIwZyZlcD12MV9naWZzX3NlYXJjaCZjdD1n/9Fhef9QrfopsmcWvIA/200w.gif" alt="Chairman">
        </div>

        <div class="about-text">
            <h1>About Our Chairman</h1>
            <p>
                Imagine a frog, full of energy and curiosity, bouncing around in a rolling chair, spinning and rolling through endless possibilities. Much like this playful frog, our chairman is always ready to leap into action, embracing new challenges with enthusiasm and a lighthearted spirit. While others may stick to the traditional way of doing things, our chairman believes in embracing change, having fun, and finding joy in the journey, no matter how bumpy the ride.
            </p>
            <p>
                With a sharp mind and a heart full of passion, just like a frog that knows how to make the most of every spin in that rolling chair, our chairman leads with both creativity and fun. Every turn brings new opportunities, and every jump leads us closer to success. Our chairman’s approach is simple—work hard, enjoy the process, and always keep rolling forward, no matter how unpredictable the path may seem.
            </p>
        </div>
    </div>
</section>
<!------------------ FULL SCREEN ABOUT SECTION END ------------------>


<style>
/* ===== FULL SCREEN MEGA PAGE LAYOUT ===== */

.about-fullscreen {
    width: 100%;
    min-height: 100vh; /* FULL SCREEN HEIGHT */
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #f5f5f5, #eaeaea);
    padding: 40px 20px;
    box-sizing: border-box;
}

/* ===== CENTER WRAPPER (MEGA PAGE) ===== */
.about-wrapper {
    width: 100%;
    max-width: 1600px;   /* MEGA PAGE WIDTH */
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 50px;
    flex-wrap: wrap;
}

/* ===== IMAGE STYLING ===== */
.about-image img {
    width: 450px;
    max-width: 100%;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
    transition: transform .3s ease;
}

.about-image img:hover {
    transform: scale(1.05);
}

/* ===== TEXT SECTION ===== */
.about-text {
    flex: 1;
    min-width: 300px;
}

.about-text h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #222;
}

.about-text p {
    font-size: 18px;
    color: #444;
    line-height: 1.8;
    text-align: justify;
}


/* ===== RESPONSIVE DESIGN ===== */

@media (max-width: 992px) {
    .about-text h1 {
        font-size: 34px;
    }

    .about-text p {
        font-size: 16px;
    }
}

@media (max-width: 768px) {
    .about-wrapper {
        flex-direction: column;
        text-align: center;
    }

    .about-image img {
        width: 85%;
        margin-bottom: 25px;
    }

    .about-text h1 {
        font-size: 30px;
    }
}

@media (max-width: 480px) {
    .about-fullscreen {
        padding: 20px;
    }

    .about-text h1 {
        font-size: 26px;
    }

    .about-text p {
        font-size: 14px;
    }
}
</style>
