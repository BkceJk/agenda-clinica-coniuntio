document.addEventListener('DOMContentLoaded', function () {

    const mainContent = document.querySelector('main');

    // --- Lógica para la transición suave de páginas (fade-in) ---
    if (mainContent) mainContent.classList.add('fade-in');

    // --- Lógica para el menú móvil ---
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeMobileMenu = document.getElementById('close-mobile-menu');

    function openMobileMenu() {
        mobileMenu.classList.remove('hidden');
        mobileMenu.classList.add('show');
    }

    function closeMobileMenuFunc() {
        mobileMenu.classList.add('hide');
        setTimeout(() => {
            mobileMenu.classList.remove('show');
            mobileMenu.classList.remove('hide');
            mobileMenu.classList.add('hidden');
        }, 300);
    }

    if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMobileMenu);
    if (closeMobileMenu) closeMobileMenu.addEventListener('click', closeMobileMenuFunc);

    const mobileLinks = document.querySelectorAll('.mobile-nav-links a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', closeMobileMenuFunc);
    });

    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(el => {
        revealObserver.observe(el);
    });

    const navbar = document.querySelector('.navbar-overlay');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    }

    const allLinks = document.querySelectorAll('a:not([href^="#"])');
    allLinks.forEach(link => {
        if (link.target === '_blank') return;
        link.addEventListener('click', function (e) {
            const url = this.href;
            if (url === window.location.href) {
                e.preventDefault();
                return;
            }
            e.preventDefault();           
            if (mainContent) mainContent.classList.remove('fade-in'); 
            setTimeout(() => {
                window.location.href = url;
            }, 200);
        });
    });

    function openModal(modal) {
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(modal) {
        if (modal) {
            modal.classList.add('hide');
            setTimeout(() => {
                modal.classList.remove('show');
                modal.classList.remove('hide');
                document.body.style.overflow = 'auto';
            }, 300);
        }
    }

    const loginBtn = document.getElementById('login-btn');
    const mobileLoginBtn = document.getElementById('mobile-login-btn');
    const loginModal = document.getElementById('login-modal');
    const closeLogin = document.querySelector('#login-modal .close-modal');

    if (loginBtn) loginBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(loginModal); });
    if (mobileLoginBtn) mobileLoginBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(loginModal); });
    if (closeLogin) closeLogin.addEventListener('click', () => closeModal(loginModal));

    const agendaBtn = document.getElementById('agenda-btn');
    const mobileAgendaBtn = document.getElementById('mobile-agenda-btn');
    const agendaModal = document.getElementById('agenda-modal');
    const closeAgenda = document.getElementById('close-agenda');
    const cancelAgendaBtn = document.getElementById('btn-cancelar-agenda');
    const agendaForm = document.getElementById('agenda-form');

    if (agendaBtn) agendaBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(agendaModal); });
    if (mobileAgendaBtn) mobileAgendaBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(agendaModal); });
    
    const footerAgendaLinks = document.querySelectorAll('.footer-agenda-link');
    footerAgendaLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            openModal(agendaModal);
        });
    });

    if (closeAgenda) closeAgenda.addEventListener('click', () => closeModal(agendaModal));

    const rutInput = document.getElementById('agenda-rut');
    if (rutInput) {
        rutInput.addEventListener('input', (e) => {
            let value = e.target.value.replace(/[^\dkK]/g, "");
            if (value.length < 2) {
                e.target.value = value;
                return;
            }
            let body = value.slice(0, -1);
            let dv = value.slice(-1).toUpperCase();
            e.target.value = body.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + "-" + dv;
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('openAgenda') === 'true') {
        openModal(agendaModal);
    }

    if (cancelAgendaBtn) cancelAgendaBtn.addEventListener('click', () => {
        agendaForm.reset();
        closeModal(agendaModal);
    });

    window.addEventListener('click', (e) => {
        if (e.target === loginModal) closeModal(loginModal);
        if (e.target === agendaModal) closeModal(agendaModal);
    });

    const getCorrectPath = (target) => {
        if (window.location.protocol === 'file:') {
            const msg = "Error de entorno: No puedes ejecutar peticiones PHP usando file://. Por favor, usa un servidor local (ej. php -S localhost:8000).";
            console.error(msg);
            return null;
        }
        const isSubfolder = window.location.pathname.includes('/nosotros/') || 
                           window.location.pathname.includes('/servicios/') || 
                           window.location.pathname.includes('/contacto/');
        return (isSubfolder ? '../' : './') + target;
    };

    // --- Lógica de Agenda ---
    if (agendaForm) {
        agendaForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(agendaForm);

            // Capturar la hora local del equipo para evitar desfases de zona horaria
            const now = new Date();
            const fechaLocal = now.getFullYear() + "-" + 
                             String(now.getMonth() + 1).padStart(2, '0') + "-" + 
                             String(now.getDate()).padStart(2, '0') + " " + 
                             String(now.getHours()).padStart(2, '0') + ":" + 
                             String(now.getMinutes()).padStart(2, '0') + ":" + 
                             String(now.getSeconds()).padStart(2, '0');
            
            formData.set('fecha_local', fechaLocal);

            const path = getCorrectPath('php/guardar_solicitud.php');
            if (!path) return;
            try {
                const response = await fetch(path, { method: 'POST', body: formData });
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error("Respuesta del servidor:", errorText);
                    alert("Error en el servidor: " + errorText);
                    return;
                }

                const result = await response.json();
                if (result.success) {
                    alert(`Solicitud enviada con éxito.\nN° de Solicitud: ${result.nSolicitud}\nSe ha enviado un correo de confirmación.`);
                    agendaForm.reset();
                    closeModal(agendaModal);
                } else {
                    alert("Error de la base de datos: " + result.error);
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Hubo un problema con la conexión al servidor.");
            }
        });
    }

    // --- Lógica de Formulario de Contacto ---
    const contactForm = document.getElementById('contact-form');
    const successContactModal = document.getElementById('success-contact-modal');
    const messageArea = document.getElementById('message');
    const charCounter = document.getElementById('char-counter');

    // Lógica del contador de caracteres
    if (messageArea && charCounter) {
        messageArea.addEventListener('input', () => {
            const currentLength = messageArea.value.length;
            charCounter.textContent = `${currentLength}/250`;
            
            if (currentLength >= 200) {
                charCounter.classList.add('char-warning');
            } else {
                charCounter.classList.remove('char-warning');
            }
        });
    }

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                const formData = new FormData(contactForm);

                // Capturar la hora local del equipo para evitar el error de "Hace -240 minutos"
                const now = new Date();
                const fechaLocal = now.getFullYear() + "-" + 
                                 String(now.getMonth() + 1).padStart(2, '0') + "-" + 
                                 String(now.getDate()).padStart(2, '0') + " " + 
                                 String(now.getHours()).padStart(2, '0') + ":" + 
                                 String(now.getMinutes()).padStart(2, '0') + ":" + 
                                 String(now.getSeconds()).padStart(2, '0');
                
                formData.set('fecha_local', fechaLocal);

                const path = getCorrectPath('php/guardar_mensaje.php');
                if (!path) return;

                const response = await fetch(path, { method: 'POST', body: formData });
                if (!response.ok) throw new Error("Error en el servidor");
                
                const result = await response.json();
                if (result.success) {
                    if (successContactModal) {
                        successContactModal.classList.add('show');
                    } else {
                        alert("¡Mensaje enviado con éxito!");
                    }
                    contactForm.reset();
                }
            } catch (error) {
                alert("Error al enviar el mensaje.");
            }
        });
    }

    // --- Lógica de Login ---
    const loginForm = document.getElementById('login-form');
    const loginFeedback = document.getElementById('login-feedback');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(loginForm);
            const path = getCorrectPath('php/login.php');
            if (!path) return;
            try {
                const response = await fetch(path, { method: 'POST', body: formData });
                if (!response.ok) {
                    const errorText = await response.text();
                    if (response.status === 405) {
                        throw new Error("El servidor no permite PHP (Error 405). Asegúrate de no usar Live Server.");
                    }
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }
                const result = await response.json();
                if (result.success) {
                    loginFeedback.textContent = "Inicio de sesión exitoso. Redirigiendo...";
                    loginFeedback.style.color = "var(--primary-color)";
                    setTimeout(() => {
                        window.location.href = getCorrectPath('dashboard.html');
                        closeModal(loginModal);
                        loginFeedback.textContent = "";
                    }, 1500);
                } else {
                    loginFeedback.textContent = result.message || "Usuario o contraseña incorrectos.";
                    loginFeedback.style.color = "var(--danger-color)";
                }
            } catch (error) {
                console.error("Error:", error);
                loginFeedback.textContent = "Error de conexión con el servidor.";
                loginFeedback.style.color = "var(--danger-color)";
            }
        });
    }
});

// Función global para cerrar modales desde botones de éxito
function closeModal(modal) {
    if (modal) {
        modal.classList.add('hide');
        setTimeout(() => {
            modal.classList.remove('show');
            modal.classList.remove('hide');
            document.body.style.overflow = 'auto';
        }, 300);
    }
}
