<style>
    .site-footer {
        background: #0f172a; /* Dark background matching body */
        color: #94a3b8; /* Muted text */
        padding: 40px 20px;
        text-align: center;
        border-top: 1px solid rgba(255,255,255,0.05);
        margin-top: auto; /* Push to bottom */
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .site-footer.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .footer-content {
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    .footer-links a {
        color: #cbd5e1;
        text-decoration: none;
        margin: 0 15px;
        transition: color 0.3s;
    }
    .footer-links a:hover {
        color: var(--accent, #0ea5e9);
    }
</style>

<footer class="site-footer" id="mainFooter">
    <div class="footer-content">
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Help Center</a>
        </div>
        <p>&copy; <?php echo date("Y"); ?> PublicEye. All rights reserved.</p>
    </div>
</footer>

<script>
    document.addEventListener('scroll', function() {
        const footer = document.getElementById('mainFooter');
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
            footer.classList.add('visible');
        }
    });
</script>
