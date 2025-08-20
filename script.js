// Indian Companies Data
const companies = [
    {
        name: "Tata Consultancy Services",
        description: "Global leader in IT services, consulting & business solutions transforming businesses through technology.",
        location: "Mumbai",
        sector: "IT Services",
        logo: "https://logo.clearbit.com/tcs.com"
    },
    {
        name: "Infosys",
        description: "Pioneering digital services and consulting, driving innovation for global enterprises.",
        location: "Bengaluru",
        sector: "Technology",
        logo: "https://logo.clearbit.com/infosys.com"
    },
    {
        name: "Reliance Industries",
        description: "Diversified conglomerate with interests in energy, petrochemicals, retail and telecommunications.",
        location: "Mumbai",
        sector: "Conglomerate",
        logo: "https://logo.clearbit.com/ril.com"
    },
    {
        name: "HDFC Bank",
        description: "Leading private sector bank offering a wide range of financial products and services.",
        location: "Mumbai",
        sector: "Banking",
        logo: "https://logo.clearbit.com/hdfcbank.com"
    },
    {
        name: "Wipro",
        description: "Global information technology, consulting and business process services company.",
        location: "Bengaluru",
        sector: "IT Services",
        logo: "https://logo.clearbit.com/wipro.com"
    },
    {
        name: "Bharti Airtel",
        description: "Telecommunications services provider offering mobile, broadband and enterprise solutions.",
        location: "New Delhi",
        sector: "Telecom",
        logo: "https://logo.clearbit.com/airtel.com"
    },
    {
        name: "Larsen & Toubro",
        description: "Multinational engaged in technology, engineering, construction, manufacturing and financial services.",
        location: "Mumbai",
        sector: "Engineering",
        logo: "https://logo.clearbit.com/larsentoubro.com"
    },
    {
        name: "HCL Technologies",
        description: "Global technology company helping enterprises reimagine their business for the digital age.",
        location: "Noida",
        sector: "IT Services",
        logo: "https://logo.clearbit.com/hcltech.com"
    },
    {
        name: "ICICI Bank",
        description: "Leading private sector bank offering a wide range of banking products and financial services.",
        location: "Mumbai",
        sector: "Banking",
        logo: "https://logo.clearbit.com/icicibank.com"
    },
    {
        name: "Adani Group",
        description: "Diversified business group with interests in resources, logistics, energy and agriculture.",
        location: "Ahmedabad",
        sector: "Conglomerate",
        logo: "https://logo.clearbit.com/adani.com"
    },
    {
        name: "Mahindra & Mahindra",
        description: "Multinational automotive manufacturing corporation and India's leading SUV maker.",
        location: "Mumbai",
        sector: "Automobile",
        logo: "https://logo.clearbit.com/mahindra.com"
    },
    {
        name: "Tech Mahindra",
        description: "Digital transformation, consulting and business re-engineering services provider.",
        location: "Pune",
        sector: "IT Services",
        logo: "https://logo.clearbit.com/techmahindra.com"
    },
    {
        name: "Sun Pharmaceutical",
        description: "Multinational pharmaceutical company manufacturing and selling formulations and active ingredients.",
        location: "Mumbai",
        sector: "Pharmaceutical",
        logo: "https://logo.clearbit.com/sunpharma.com"
    },
    {
        name: "Flipkart",
        description: "Leading e-commerce marketplace offering products across categories with a focus on value shopping.",
        location: "Bengaluru",
        sector: "E-commerce",
        logo: "https://logo.clearbit.com/flipkart.com"
    },
    {
        name: "Zomato",
        description: "Restaurant search and discovery service providing in-depth information for dining out.",
        location: "Gurugram",
        sector: "Food Tech",
        logo: "https://logo.clearbit.com/zomato.com"
    },
    {
        name: "Byju's",
        description: "Educational technology and online tutoring firm revolutionizing learning experiences.",
        location: "Bengaluru",
        sector: "EdTech",
        logo: "https://logo.clearbit.com/byjus.com"
    },
    {
        name: "Ola Cabs",
        description: "Ride-hailing platform offering vehicle for hire and micro mobility services.",
        location: "Bengaluru",
        sector: "Transportation",
        logo: "https://logo.clearbit.com/olacabs.com"
    },
    {
        name: "Paytm",
        description: "Digital payments and financial services company driving India's cashless revolution.",
        location: "Noida",
        sector: "FinTech",
        logo: "https://logo.clearbit.com/paytm.com"
    },
    {
        name: "MakeMyTrip",
        description: "Leading online travel company providing comprehensive travel-related services.",
        location: "Gurugram",
        sector: "Travel",
        logo: "https://logo.clearbit.com/makemytrip.com"
    },
    {
        name: "Dr. Reddy's Laboratories",
        description: "Multinational pharmaceutical company engaged in generic medicines and active ingredients.",
        location: "Hyderabad",
        sector: "Pharmaceutical",
        logo: "https://logo.clearbit.com/drreddys.com"
    }
];

// Initialize Companies Carousel
const carousel = document.getElementById('companiesCarousel');
let currentIndex = 0;

// Create company cards
companies.forEach((company, index) => {
    const card = document.createElement('div');
    card.className = `company-card ${index === 0 ? 'active' : ''}`;
    card.innerHTML = `
                <span class="sector-indicator">${company.sector}</span>
                <img src="${company.logo}" alt="${company.name}" class="company-logo" onerror="this.src='https://via.placeholder.com/150/CFDEE7/0A369D?text=${company.name.split(' ')[0]}'">
                <h3 class="company-name">${company.name}</h3>
                <p class="company-details">${company.description}</p>
                <p class="company-location">
                    <i class="fas fa-map-marker-alt"></i> ${company.location}
                </p>
            `;
    carousel.appendChild(card);
});

// Rotate companies every 3 seconds
setInterval(() => {
    const cards = document.querySelectorAll('.company-card');
    cards[currentIndex].classList.remove('active');
    cards[currentIndex].classList.add('fade-out');

    currentIndex = (currentIndex + 1) % companies.length;

    setTimeout(() => {
        cards.forEach(card => card.classList.remove('fade-out'));
        cards[currentIndex].classList.add('active');
    }, 1000);
}, 3000);
function scrollCarousel(direction) {
    const carousel = document.getElementById('jobCarousel');
    const card = carousel.querySelector('.job-card');
    if (!card) return;
    const scrollAmount = card.offsetWidth + 24; // 24px gap
    carousel.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
}
function smoothScrollToTop(e) {
    e.preventDefault();
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

    // If you want to actually reload the page after scrolling
    setTimeout(() => {
        window.location.href = 'index.html';
    }, 1000); // Matches scroll duration
}
document.addEventListener('DOMContentLoaded', function () {
    const deleteBtn = document.getElementById('deleteProfileBtn');
    const confirmationDialog = document.getElementById('deleteConfirmation');
    const cancelBtn = document.getElementById('cancelDelete');
    const confirmBtn = document.getElementById('confirmDelete');

    // Store the right-click blocker reference
    let rightClickBlocker = null;

    if (deleteBtn) {
        deleteBtn.addEventListener('click', function (e) {
            e.preventDefault();

            // Show modal
            confirmationDialog.style.display = 'flex';

            // Block right-click on the entire document
            rightClickBlocker = function (e) {
                e.preventDefault();
                return false;
            };
            document.addEventListener('contextmenu', rightClickBlocker, true);

            // Disable all interactive elements except the modal
            document.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach(el => {
                if (!confirmationDialog.contains(el)) {
                    el.setAttribute('data-original-tabindex', el.tabIndex);
                    el.tabIndex = -1;
                    el.style.pointerEvents = 'none';
                }
            });
        });

        cancelBtn.addEventListener('click', function () {
            closeModal();
        });

        confirmBtn.addEventListener('click', function () {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Deleting...';

            fetch('delete-profile.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ confirm: true })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeModal();
                        window.location.href = 'header.php';
                    } else {
                        alert('Error deleting profile: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting your profile.');
                })
                .finally(() => {
                    if (!confirmBtn.disabled) {
                        confirmBtn.disabled = false;
                        confirmBtn.textContent = 'Delete Profile';
                    }
                });
        });
    }

    function closeModal() {
        confirmationDialog.style.display = 'none';

        // Remove right-click blocker
        if (rightClickBlocker) {
            document.removeEventListener('contextmenu', rightClickBlocker, true);
            rightClickBlocker = null;
        }

        // Re-enable all interactive elements
        document.querySelectorAll('[data-original-tabindex]').forEach(el => {
            el.tabIndex = el.getAttribute('data-original-tabindex');
            el.removeAttribute('data-original-tabindex');
            el.style.pointerEvents = '';
        });
    }
});


// Alternative version that just scrolls without reloading
// function smoothScrollToTop(e) {
//     e.preventDefault();
//     const heroSection = document.querySelector('.hero');
//     heroSection.scrollIntoView({
//         behavior: 'smooth',
//         block: 'start'
//     });
// }
