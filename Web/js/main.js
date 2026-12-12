// Manejo de modales
document.addEventListener('DOMContentLoaded', function() {
    const loginBtn = document.querySelector('.btn-login');
    const registerBtn = document.querySelector('.btn-register');
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const closeBtns = document.querySelectorAll('.close-btn');
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    // Abrir modal de login
    loginBtn.addEventListener('click', function(e) {
        e.preventDefault();
        loginModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    // Abrir modal de registro
    registerBtn.addEventListener('click', function(e) {
        e.preventDefault();
        registerModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    // Cerrar modales
    closeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            loginModal.classList.remove('active');
            registerModal.classList.remove('active');
            document.body.style.overflow = 'auto';
        });
    });

    // Cerrar modales al hacer clic fuera
    window.addEventListener('click', function(e) {
        if (e.target === loginModal || e.target === registerModal) {
            loginModal.classList.remove('active');
            registerModal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });

    // Toggle hamburger menu
    hamburger.addEventListener('click', function() {
        this.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Cerrar menú al hacer clic en un enlace
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });

    // Navegación suave
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Validación de formularios
    const loginForm = document.querySelector('.login-form');
    const registerForm = document.querySelector('.register-form');

    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        if (!email || !password) {
            alert('Por favor, completa todos los campos');
            return;
        }

        if (!email.includes('@') || !email.includes('.')) {
            alert('Por favor, ingresa un correo electrónico válido');
            return;
        }

        if (password.length < 6) {
            alert('La contraseña debe tener al menos 6 caracteres');
            return;
        }

        alert('¡Inicio de sesión exitoso!');
        loginModal.classList.remove('active');
        document.body.style.overflow = 'auto';
    });

    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const firstName = document.getElementById('firstName').value;
        const lastName = document.getElementById('lastName').value;
        const email = document.getElementById('registerEmail').value;
        const password = document.getElementById('registerPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (!firstName || !lastName || !email || !password || !confirmPassword) {
            alert('Por favor, completa todos los campos');
            return;
        }

        if (!email.includes('@') || !email.includes('.')) {
            alert('Por favor, ingresa un correo electrónico válido');
            return;
        }

        if (password.length < 6) {
            alert('La contraseña debe tener al menos 6 caracteres');
            return;
        }

        if (password !== confirmPassword) {
            alert('Las contraseñas no coinciden');
            return;
        }

        alert('¡Registro exitoso! Bienvenido a AutoPremium.');
        registerModal.classList.remove('active');
        document.body.style.overflow = 'auto';
    });

    // Animación de scroll para el navbar
    let lastScrollTop = 0;
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 100) {
            navbar.style.background = 'rgba(26, 26, 46, 0.98)';
            navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.5)';
        } else {
            navbar.style.background = 'rgba(26, 26, 46, 0.95)';
            navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.3)';
        }

        lastScrollTop = scrollTop;
    });

    // Efecto de revelado al hacer scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.vehicle-card, .service-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(50px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
});
// ============================================
// VEHÍCULOS - INTERACTIVIDAD COMPLETA
// ============================================

document.addEventListener('DOMContentLoaded', function() {

    // ---------- DATOS DE VEHÍCULOS ----------
   const vehicleData = {
        1: {
            id: 'AV-001',
            title: 'Chevrolet Joy 2023',
            year: '2023',
            mileage: '75,000 km',
            transmission: 'Manual',
            fuel: 'Gasolina',
            price: '$39.000.000',
            monthly: '$1.100.000/mes',
            topSpeed: '160 km/h',
            acceleration: '9.8 seg',
            horsepower: '80 HP',
            torque: '110 Nm',
            rating: '4.9',
            description: '✨ ¡Excelente opción para quien busca un vehículo moderno, económico y confiable! Este Chevrolet Joy 2023 combina comodidad, buen espacio interior y economía para el día a día. Ideal para uso familiar, trabajo o simplemente para quien quiere un carro reciente a un excelente precio.',
            badges: ['Económico', '¡Oferta!'],
            badgeClasses: ['badge-economico', 'badge-featured'],
            features: [
                'Modelo 2023',
                '75.000 kilómetros',
                'Excelente presentación',
                'Amplio y cómodo',
                'Económico de mantener',
                'Listo para disfrutar'
            ],
            images: [
                'img/chevy-joy-1.jpg',
                'img/chevy-joy-2.jpg',
                'img/chevy-joy-3.jpg',
                'img/chevy-joy-4.jpg',
                'img/chevy-joy-5.jpg',
                'img/chevy-joy-6.jpg',
                'img/chevy-joy-7.jpg'
            ],
            priceBadge: '¡Precio Especial!',
            saveBadge: '¡Plata!' 
        },
        2: {
            id: 'AV-002',
            title: 'Mercedes-Benz S-Class',
            year: '2025',
            mileage: '8,500 km',
            transmission: 'Automático',
            fuel: 'Híbrido',
            price: '$189,500',
            monthly: '$249/mes',
            topSpeed: '250 km/h',
            acceleration: '4.1 seg',
            horsepower: '510 HP',
            torque: '650 Nm',
            rating: '5.0',
            description: 'El Mercedes-Benz S-Class redefine el lujo y la tecnología. Con un motor híbrido que combina eficiencia y potencia, ofrece una experiencia de conducción inigualable. Su interior está equipado con los mejores materiales y la más avanzada tecnología de asistencia.',
            badges: ['Lujo', 'Nuevo'],
            badgeClasses: ['badge-lujo', 'badge-new'],
            features: [
                'Asientos de masaje y climatización',
                'Sistema de sonido Burmester 3D',
                'Asistencia de conducción autónoma nivel 3',
                'Pantalla OLED de 12.8 pulgadas',
                'Iluminación ambiental de 64 colores',
                'Suspensión neumática adaptativa'
            ],
            images: [
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=600&h=400&fit=crop'
            ],
            priceBadge: '',
            saveBadge: ''
        },
        3: {
            id: 'AV-003',
            title: 'Range Rover Sport',
            year: '2024',
            mileage: '15,200 km',
            transmission: 'Automático',
            fuel: 'Diésel',
            price: '$159,900',
            monthly: '$210/mes',
            topSpeed: '230 km/h',
            acceleration: '5.2 seg',
            horsepower: '400 HP',
            torque: '550 Nm',
            rating: '4.9',
            description: 'El Range Rover Sport combina el lujo con la capacidad todoterreno. Su motor diésel ofrece un excelente equilibrio entre rendimiento y eficiencia. Ideal para quienes buscan elegancia y aventura en un solo vehículo.',
            badges: ['SUV', 'Oferta'],
            badgeClasses: ['badge-suv', 'badge-offer'],
            features: [
                'Tracción integral 4x4 con Terrain Response',
                'Suspensión neumática ajustable',
                'Sistema de entretenimiento para pasajeros traseros',
                'Techos panorámico de cristal',
                'Asientos de cuero Windsor',
                'Sistema de sonido Meridian'
            ],
            images: [
                'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1533555506031-9c2f1b5a9dd1?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1541899481282-d53b7453a0e6?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?w=600&h=400&fit=crop'
            ],
            priceBadge: '',
            saveBadge: '¡Ahorra $20,000!'
        },
        4: {
            id: 'AV-004',
            title: 'Renault Kwid',
            year: '2024',
            mileage: '5,800 km',
            transmission: 'Manual',
            fuel: 'Gasolina',
            price: '$42,900',
            monthly: '$399/mes',
            topSpeed: '160 km/h',
            acceleration: '9.8 seg',
            horsepower: '80 HP',
            torque: '110 Nm',
            rating: '4.0',
            description: 'El Renault Kwid es el vehículo perfecto para la ciudad. Compacto, económico y ágil, ofrece una conducción cómoda con un consumo de combustible excepcional. Ideal para quienes buscan funcionalidad y ahorro.',
            badges: ['Económico', 'Mejor Precio'],
            badgeClasses: ['badge-economico', 'badge-best'],
            features: [
                'Aire acondicionado',
                'Conexión Bluetooth y USB',
                'Dirección asistida eléctrica',
                'Sistema de frenos ABS',
                'Airbags frontales',
                'Computadora de viaje'
            ],
            images: [
                'https://images.unsplash.com/photo-1541899481282-d53b7453a0e6?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1552519507-88aa2dfa9fdb?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&h=400&fit=crop'
            ],
            priceBadge: '¡Desde $399/mes!',
            saveBadge: ''
        },
        5: {
            id: 'AV-005',
            title: 'Toyota Prado',
            year: '2024',
            mileage: '18,300 km',
            transmission: 'Automático',
            fuel: 'Diésel',
            price: '$145,000',
            monthly: '$189/mes',
            topSpeed: '210 km/h',
            acceleration: '6.8 seg',
            horsepower: '350 HP',
            torque: '500 Nm',
            rating: '4.7',
            description: 'El Toyota Prado es el SUV de referencia para quienes buscan fiabilidad y capacidad. Su motor diésel ofrece un excelente rendimiento tanto en ciudad como en carretera. Con espacio para 7 pasajeros, es perfecto para la familia.',
            badges: ['SUV', 'Destacado'],
            badgeClasses: ['badge-suv', 'badge-featured'],
            features: [
                'Tracción 4x4 con diferencial de bloqueo',
                'Capacidad para 7 pasajeros',
                'Sistema de entretenimiento',
                'Cámara de reversa',
                'Asientos de cuero',
                'Techo panorámico'
            ],
            images: [
                'https://images.unsplash.com/photo-1533555506031-9c2f1b5a9dd1?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=600&h=400&fit=crop'
            ],
            priceBadge: '',
            saveBadge: ''
        },
        6: {
            id: 'AV-006',
            title: 'BMW 7 Series',
            year: '2025',
            mileage: '3,200 km',
            transmission: 'Automático',
            fuel: 'Gasolina',
            price: '$215,000',
            monthly: '$279/mes',
            topSpeed: '280 km/h',
            acceleration: '3.8 seg',
            horsepower: '600 HP',
            torque: '700 Nm',
            rating: '5.0',
            description: 'El BMW 7 Series es la máxima expresión de lujo y tecnología. Con un motor V8 que entrega 600 caballos de fuerza, ofrece una experiencia de conducción emocionante y confort absoluto. Ideal para quienes exigen lo mejor.',
            badges: ['Lujo', 'Nuevo'],
            badgeClasses: ['badge-lujo', 'badge-new'],
            features: [
                'Minibar y refrigerador',
                'Pantallas traseras de 12 pulgadas',
                'Asientos ejecutivos con masaje',
                'Sistema de sonido Bowers & Wilkins',
                'Asistencia de conducción autónoma',
                'Suspensión adaptativa'
            ],
            images: [
                'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=600&h=400&fit=crop',
                'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=600&h=400&fit=crop'
            ],
            priceBadge: '',
            saveBadge: ''
        }
    };

    // ---------- FILTROS ----------
    const filterBtns = document.querySelectorAll('.filter-btn');
    const vehicleCards = document.querySelectorAll('.vehicle-card');
    const searchInput = document.getElementById('vehicleSearch');

    function filterVehicles(category, searchTerm = '') {
        let visibleCount = 0;
        vehicleCards.forEach((card) => {
            const cardCategory = card.dataset.category;
            const cardName = card.dataset.name || '';
            const matchesCategory = category === 'all' || cardCategory === category;
            const matchesSearch = searchTerm === '' || cardName.toLowerCase().includes(searchTerm.toLowerCase());

            if (matchesCategory && matchesSearch) {
                card.style.display = 'block';
                card.style.animation = 'none';
                requestAnimationFrame(() => {
                    card.style.animation = `cardReveal 0.5s ease forwards`;
                    card.style.animationDelay = (visibleCount * 0.06) + 's';
                });
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const category = this.dataset.filter;
            const searchTerm = searchInput ? searchInput.value.trim() : '';
            filterVehicles(category, searchTerm);
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const activeFilter = document.querySelector('.filter-btn.active');
            const category = activeFilter ? activeFilter.dataset.filter : 'all';
            filterVehicles(category, this.value.trim());
        });
    }

    // ---------- FAVORITOS ----------
    document.querySelectorAll('.btn-favorite').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
            const icon = this.querySelector('i');
            if (this.classList.contains('active')) {
                icon.className = 'fas fa-heart';
                this.style.transform = 'scale(1.3)';
                setTimeout(() => { this.style.transform = 'scale(1)'; }, 300);
            } else {
                icon.className = 'far fa-heart';
            }
        });
    });

    // ---------- SHARE ----------
    document.querySelectorAll('.btn-share').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const card = this.closest('.vehicle-card');
            const title = card.querySelector('.card-header h3')?.textContent || 'Vehículo';
            const url = window.location.href;
            
            if (navigator.share) {
                navigator.share({
                    title: `AutoValor 360 - ${title}`,
                    text: `Mira este increíble vehículo: ${title}`,
                    url: url
                }).catch(() => {});
            } else {
                navigator.clipboard.writeText(`${title} - ${url}`).then(() => {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    setTimeout(() => { this.innerHTML = originalHTML; }, 1500);
                });
            }
        });
    });

    // ---------- VISTA RÁPIDA / VER DETALLES ----------
    function openDetailModal(id) {
        const data = vehicleData[id];
        if (!data) return;

        // Llenar datos
        document.getElementById('detailTitle').textContent = data.title;
        document.getElementById('detailYear').textContent = data.year;
        document.getElementById('detailMileage').textContent = data.mileage;
        document.getElementById('detailTransmission').textContent = data.transmission;
        document.getElementById('detailFuel').textContent = data.fuel;
        document.getElementById('detailCode').textContent = data.id;
        document.getElementById('detailPrice').textContent = data.price;
        document.getElementById('detailMonthly').textContent = data.monthly;
        document.getElementById('detailTopSpeed').textContent = data.topSpeed;
        document.getElementById('detailAcceleration').textContent = data.acceleration;
        document.getElementById('detailHorsepower').textContent = data.horsepower;
        document.getElementById('detailTorque').textContent = data.torque;
        document.getElementById('detailRating').textContent = data.rating;
        document.getElementById('detailDescription').textContent = data.description;

        // Badges
        const badge1 = document.getElementById('detailBadge1');
        const badge2 = document.getElementById('detailBadge2');
        badge1.textContent = data.badges[0] || '';
        badge1.className = `badge ${data.badgeClasses[0] || ''}`;
        if (data.badges[1]) {
            badge2.textContent = data.badges[1];
            badge2.className = `badge ${data.badgeClasses[1] || ''}`;
            badge2.style.display = 'inline-flex';
        } else {
            badge2.style.display = 'none';
        }

        // Price badges
        const priceBadge = document.getElementById('detailPriceBadge');
        const saveBadge = document.getElementById('detailSaveBadge');
        if (data.priceBadge) {
            priceBadge.textContent = data.priceBadge;
            priceBadge.style.display = 'inline-flex';
        } else {
            priceBadge.style.display = 'none';
        }
        if (data.saveBadge) {
            saveBadge.textContent = data.saveBadge;
            saveBadge.style.display = 'inline-flex';
        } else {
            saveBadge.style.display = 'none';
        }

        // Características
        const featuresList = document.getElementById('detailFeaturesList');
        featuresList.innerHTML = data.features.map(f => 
            `<li><i class="fas fa-check-circle"></i> ${f}</li>`
        ).join('');

        // Imágenes
        const mainImage = document.getElementById('detailMainImage');
        mainImage.src = data.images[0] || '';
        mainImage.alt = data.title;

        const thumbnails = document.querySelectorAll('.detail-thumbnails img');
        thumbnails.forEach((thumb, index) => {
            if (data.images[index]) {
                thumb.src = data.images[index];
                thumb.style.display = 'block';
                thumb.className = index === 0 ? 'active' : '';
            } else {
                thumb.style.display = 'none';
            }
        });

        // Actualizar link de WhatsApp
        const whatsappLink = document.getElementById('detailWhatsAppLink');
        const message = encodeURIComponent(`Hola AutoValor 360! Quiero cotizar el ${data.title} - Código: ${data.id}`);
        whatsappLink.href = `https://wa.me/573001234567?text=${message}`;

        // Mostrar modal
        const modal = document.getElementById('vehicleDetailModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Eventos para botones "Ver Detalles"
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            openDetailModal(id);
        });
    });

    // Eventos para botones "Vista Rápida"
    document.querySelectorAll('.btn-quick-view').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const id = this.dataset.id;
            openDetailModal(id);
        });
    });

    // ---------- CERRAR MODAL ----------
    window.closeDetailModal = function() {
        const modal = document.getElementById('vehicleDetailModal');
        modal.classList.remove('active');
        document.body.style.overflow = '';
    };

    // Cerrar con click en overlay
    document.querySelector('.detail-modal-overlay')?.addEventListener('click', closeDetailModal);

    // Cerrar con botón cerrar
    document.querySelector('.detail-close')?.addEventListener('click', closeDetailModal);

    // Cerrar con ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('vehicleDetailModal');
            if (modal.classList.contains('active')) {
                closeDetailModal();
            }
        }
    });

    // ---------- CAMBIAR IMAGEN EN MODAL ----------
    window.changeDetailImage = function(element) {
        const thumbnails = document.querySelectorAll('.detail-thumbnails img');
        thumbnails.forEach(t => t.classList.remove('active'));
        element.classList.add('active');
        const mainImage = document.getElementById('detailMainImage');
        mainImage.src = element.src;
    };

    // ---------- VER MÁS VEHÍCULOS ----------
    document.querySelector('.btn-view-more')?.addEventListener('click', function() {
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cargando...';
        this.disabled = true;
        
        setTimeout(() => {
            this.innerHTML = '✨ Todos los vehículos cargados';
            this.style.background = '#27ae60';
            this.style.borderColor = '#27ae60';
            this.style.color = 'white';
            this.disabled = true;
        }, 1500);
    });

});