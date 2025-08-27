document.addEventListener('DOMContentLoaded', function() {
    // Inicialização do site
    console.log('FinançasPro - Site carregado');
    
    // Animação suave para links de navegação
    const navLinks = document.querySelectorAll('.main-nav a, .footer-links a, a[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Apenas para links internos
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Formulário de newsletter no footer
    const footerNewsletterForm = document.querySelector('.footer-newsletter form');
    if (footerNewsletterForm) {
        footerNewsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const emailInput = this.querySelector('input[type="email"]');
            const email = emailInput.value.trim();
            
            if (email && isValidEmail(email)) {
                // Simulação de envio
                console.log('Email cadastrado:', email);
                emailInput.value = '';
                alert('Obrigado por se inscrever em nossa newsletter!');
            } else {
                alert('Por favor, insira um email válido.');
            }
        });
    }
    
    // Formulário de newsletter na seção dedicada
    const sectionNewsletterForm = document.querySelector('.newsletter-form');
    if (sectionNewsletterForm) {
        const newsletterButton = sectionNewsletterForm.querySelector('.newsletter-button');
        if (newsletterButton) {
            newsletterButton.addEventListener('click', function(e) {
                e.preventDefault();
                const emailInput = sectionNewsletterForm.querySelector('.newsletter-input');
                const email = emailInput.value.trim();
                
                if (email && isValidEmail(email)) {
                    console.log('Email cadastrado na newsletter:', email);
                    emailInput.value = '';
                    alert('Obrigado por se inscrever em nossa newsletter!');
                } else {
                    alert('Por favor, insira um email válido.');
                }
            });
        }
    }
    
    // Função para validar email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Efeito de destaque nos cards de recursos
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
        });
    });
    
    // Toggle de preços (mensal/anual)
    const pricingToggle = document.querySelector('.pricing-toggle-switch');
    if (pricingToggle) {
        const monthlyText = document.querySelector('.pricing-toggle-text:first-child');
        const yearlyText = document.querySelector('.pricing-toggle-text:last-child');
        const premiumPrice = document.querySelector('.pricing-plan.popular .pricing-price');
        const familyPrice = document.querySelector('.pricing-plan:last-child .pricing-price');
        
        pricingToggle.addEventListener('click', function() {
            this.classList.toggle('yearly');
            
            if (this.classList.contains('yearly')) {
                monthlyText.classList.remove('active');
                yearlyText.classList.add('active');
                if (premiumPrice) premiumPrice.innerHTML = 'R$23,92 <span>/mês</span>';
                if (familyPrice) familyPrice.innerHTML = 'R$39,92 <span>/mês</span>';
            } else {
                yearlyText.classList.remove('active');
                monthlyText.classList.add('active');
                if (premiumPrice) premiumPrice.innerHTML = 'R$29,90 <span>/mês</span>';
                if (familyPrice) familyPrice.innerHTML = 'R$49,90 <span>/mês</span>';
            }
        });
    }
    
    // Menu mobile
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.style.display = navMenu.style.display === 'block' ? 'none' : 'block';
        });
    }
    
    // Simulação de dados para demonstração (em um site real, esses dados viriam do backend)
    const demoData = {
        saldoTotal: 12450.00,
        receitas: 5730.00,
        despesas: 3280.00,
        receitasMensais: [3200, 4500, 5800, 3800, 5200],
        despesasMensais: [2800, 3100, 2900, 3000, 3280],
        categoriasDespesas: [
            { nome: 'Moradia', valor: 1148.00, percentual: 35 },
            { nome: 'Alimentação', valor: 820.00, percentual: 25 },
            { nome: 'Transporte', valor: 656.00, percentual: 20 },
            { nome: 'Outros', valor: 656.00, percentual: 20 }
        ]
    };
    
    // Função para formatar valores monetários
    function formatarMoeda(valor) {
        return valor.toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });
    }
    
    // Exibir dados de demonstração se estiver na página de dashboard
    if (window.location.pathname.includes('dashboard')) {
        // Aqui seria implementada a lógica para exibir os dados no dashboard
        console.log('Dados de demonstração carregados para o dashboard');
    }
    
    // Inicializar carrossel de depoimentos se existir
    const testimonialSlider = document.querySelector('.testimonials-slider');
    if (testimonialSlider) {
        // Aqui seria implementado um carrossel real com uma biblioteca como Swiper ou Slick
        console.log('Carrossel de depoimentos inicializado');
        
        // Simulação simples de carrossel
        const testimonials = testimonialSlider.querySelectorAll('.testimonial-card, .testimonial');
        let currentIndex = 0;
        
        // Mostrar apenas o depoimento atual
        function updateTestimonials() {
            testimonials.forEach((testimonial, index) => {
                if (index === currentIndex) {
                    testimonial.style.display = 'block';
                    testimonial.style.opacity = '1';
                } else {
                    testimonial.style.opacity = '0';
                    setTimeout(() => {
                        testimonial.style.display = 'none';
                    }, 500);
                }
            });
        }
        
        // Inicializar exibição
        if (testimonials.length > 1) {
            updateTestimonials();
            
            // Alternar depoimentos a cada 5 segundos
            setInterval(() => {
                currentIndex = (currentIndex + 1) % testimonials.length;
                updateTestimonials();
            }, 5000);
        }
    }
});