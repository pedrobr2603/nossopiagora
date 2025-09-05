<?php
// footer.php
?>
        </div> <!-- Fecha .container do main-content -->
    </main>

    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2024 AutoSocial - Todos os direitos reservados</p>
                <nav class="footer-nav">
                    <a href="about.php">📖 Sobre</a>
                    <a href="contact.php">📞 Contato</a>
                    <a href="terms.php">📜 Termos de Uso</a>
                    <a href="privacy.php">🔒 Privacidade</a>
                </nav>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script src="js/auth.js"></script>
    <script src="js/posts.js"></script>
    
    <script>
        // Scripts básicos para melhorar a experiência
        document.addEventListener('DOMContentLoaded', function() {
            // Fechar mensagens de alerta automaticamente
            setTimeout(function() {
                const messages = document.querySelectorAll('.error-message, .success-message');
                messages.forEach(message => {
                    message.style.opacity = '0';
                    setTimeout(() => message.remove(), 300);
                });
            }, 5000);
            
            // Validação de formulários
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const requiredFields = form.querySelectorAll('[required]');
                    let valid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            valid = false;
                            field.style.borderColor = 'var(--primary-color)';
                        }
                    });
                    
                    if (!valid) {
                        e.preventDefault();
                        alert('Por favor, preencha todos os campos obrigatórios.');
                    }
                });
            });
        });
    </script>
</body>
</html>