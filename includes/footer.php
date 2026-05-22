    </main>
    
    <!-- Entry Animation for Dashboard Elements -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            gsap.from(".main-content > *", {
                duration: 0.8,
                y: 30,
                opacity: 0,
                stagger: 0.1,
                ease: "power3.out"
            });
        });
    </script>
</body>
</html>
