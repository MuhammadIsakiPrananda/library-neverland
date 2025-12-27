/**
 * Rating System Component
 * Modern star rating with reviews functionality
 */

class RatingSystem {
    constructor(options = {}) {
        this.container = options.container;
        this.bookId = options.bookId;
        this.currentRating = options.currentRating || 0;
        this.readonly = options.readonly || false;
        this.onRate = options.onRate || (() => {});
        this.init();
    }

    init() {
        this.render();
        if (!this.readonly) {
            this.attachEventListeners();
        }
    }

    render() {
        const starsHtml = this.generateStars();
        const template = `
            <div class="rating-container">
                <div class="rating-stars" data-rating="${this.currentRating}">
                    ${starsHtml}
                </div>
                ${!this.readonly ? `
                    <div class="rating-value">
                        <span class="current-rating">${this.currentRating.toFixed(1)}</span>
                        <span class="rating-text">/ 5.0</span>
                    </div>
                ` : ''}
            </div>
        `;
        
        if (this.container) {
            this.container.innerHTML = template;
        }
    }

    generateStars() {
        let html = '';
        for (let i = 1; i <= 5; i++) {
            const isFull = i <= Math.floor(this.currentRating);
            const isHalf = !isFull && i <= Math.ceil(this.currentRating);
            const className = isFull ? 'star active' : (isHalf ? 'star half' : 'star');
            html += `<span class="${className}" data-value="${i}">★</span>`;
        }
        return html;
    }

    attachEventListeners() {
        const stars = this.container.querySelectorAll('.star');
        
        stars.forEach(star => {
            star.addEventListener('click', (e) => {
                const value = parseInt(e.target.dataset.value);
                this.setRating(value);
                this.onRate(value, this.bookId);
            });

            star.addEventListener('mouseenter', (e) => {
                const value = parseInt(e.target.dataset.value);
                this.highlightStars(value);
            });
        });

        this.container.querySelector('.rating-stars').addEventListener('mouseleave', () => {
            this.highlightStars(this.currentRating);
        });
    }

    highlightStars(value) {
        const stars = this.container.querySelectorAll('.star');
        stars.forEach((star, index) => {
            if (index < value) {
                star.classList.add('active');
                star.classList.remove('half');
            } else {
                star.classList.remove('active', 'half');
            }
        });
    }

    setRating(value) {
        this.currentRating = value;
        this.render();
        if (!this.readonly) {
            this.attachEventListeners();
        }
    }

    static createStarRatingHTML(rating, count = null) {
        let html = '<div class="rating-average">';
        html += '<div class="rating-stars">';
        
        for (let i = 1; i <= 5; i++) {
            const isFull = i <= Math.floor(rating);
            const isHalf = !isFull && i <= Math.ceil(rating);
            const className = isFull ? 'star active' : (isHalf ? 'star half' : 'star');
            html += `<span class="${className}">★</span>`;
        }
        
        html += '</div>';
        html += `<span class="rating-count">${rating.toFixed(1)}`;
        if (count !== null) {
            html += ` (${count} review${count !== 1 ? 's' : ''})`;
        }
        html += '</span>';
        html += '</div>';
        
        return html;
    }
}

/**
 * Review Component
 */
class ReviewCard {
    constructor(review) {
        this.review = review;
    }

    render() {
        return `
            <div class="review-card card">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="avatar avatar-small" style="background: var(--primary-gradient);">
                            <span class="avatar-initials">${this.getInitials(this.review.userName)}</span>
                        </div>
                        <div>
                            <h4 class="review-author">${this.review.userName}</h4>
                            <div class="review-meta">
                                ${RatingSystem.createStarRatingHTML(this.review.rating)}
                                <span class="review-date">${this.formatDate(this.review.createdAt)}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="review-body">
                    <p>${this.review.comment}</p>
                </div>
                ${this.review.helpful !== undefined ? `
                    <div class="review-actions">
                        <button class="helpful-btn ${this.review.userFoundHelpful ? 'active' : ''}"
                                data-review-id="${this.review.id}">
                            <i data-lucide="thumbs-up"></i>
                            Helpful (${this.review.helpful})
                        </button>
                    </div>
                ` : ''}
            </div>
        `;
    }

    getInitials(name) {
        return name
            .split(' ')
            .map(word => word[0])
            .join('')
            .toUpperCase()
            .substring(0, 2);
    }

    formatDate(date) {
        const d = new Date(date);
        const now = new Date();
        const diff = now - d;
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        
        if (days === 0) return 'Today';
        if (days === 1) return 'Yesterday';
        if (days < 7) return `${days} days ago`;
        if (days < 30) return `${Math.floor(days / 7)} weeks ago`;
        if (days < 365) return `${Math.floor(days / 30)} months ago`;
        return `${Math.floor(days / 365)} years ago`;
    }
}

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { RatingSystem, ReviewCard };
}
