/**
 * Avatar Generator
 * Generate avatars from initials with gradient backgrounds
 */

class AvatarGenerator {
    constructor() {
        this.gradients = [
            'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
            'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
            'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
            'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
            'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
            'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
            'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)',
            'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
            'linear-gradient(135deg, #ff6e7f 0%, #bfe9ff 100%)',
            'linear-gradient(135deg, #0d9488 0%, #059669 100%)', // Theme color
            'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)'  // Accent color
        ];
    }

    /**
     * Get initials from name
     * @param {string} name - Full name
     * @returns {string} - Initials (max 2 characters)
     */
    getInitials(name) {
        if (!name) return '?';
        
        const parts = name.trim().split(' ');
        if (parts.length === 1) {
            return parts[0].substring(0, 2).toUpperCase();
        }
        
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    /**
     * Get gradient based on name (consistent)
     * @param {string} name - Name for hash
     * @returns {string} - CSS gradient
     */
    getGradient(name) {
        if (!name) return this.gradients[0];
        
        // Simple hash function for consistent colors
        let hash = 0;
        for (let i = 0; i < name.length; i++) {
            hash = name.charCodeAt(i) + ((hash << 5) - hash);
        }
        
        const index = Math.abs(hash) % this.gradients.length;
        return this.gradients[index];
    }

    /**
     * Generate avatar HTML
     * @param {string} name - Full name
     * @param {number} size - Avatar size in pixels
     * @param {string} imageUrl - Optional image URL
     * @returns {string} - HTML string
     */
    generate(name, size = 40, imageUrl = null) {
        if (imageUrl) {
            return `
                <div class="avatar" style="width: ${size}px; height: ${size}px;">
                    <img src="${imageUrl}" alt="${name}" onerror="this.parentElement.innerHTML = window.avatarGenerator.generate('${name}', ${size});">
                </div>
            `;
        }

        const initials = this.getInitials(name);
        const gradient = this.getGradient(name);
        const fontSize = Math.round(size * 0.4);

        return `
            <div class="avatar avatar-initials" style="
                width: ${size}px;
                height: ${size}px;
                background: ${gradient};
                font-size: ${fontSize}px;
            ">
                <span>${initials}</span>
            </div>
        `;
    }

    /**
     * Create avatar element
     * @param {string} containerId - Container element ID
     * @param {string} name - Full name
     * @param {Object} options - Options
     */
    create(containerId, name, options = {}) {
        const {
            size = 40,
            imageUrl = null,
            clickable = false,
            onClick = null
        } = options;

        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = this.generate(name, size, imageUrl);
        
        if (clickable && onClick) {
            const avatar = container.querySelector('.avatar');
            avatar.style.cursor = 'pointer';
            avatar.addEventListener('click', onClick);
        }
    }

    /**
     * Handle avatar upload
     * @param {File} file - Image file
     * @param {Function} callback - Callback with result
     */
    async upload(file, callback) {
        // Validate file
        if (!file.type.match('image.*')) {
            window.toast.error('File harus berupa gambar');
            return;
        }

        if (file.size > 5 * 1024 * 1024) { // 5MB
            window.toast.error('Ukuran file maksimal 5MB');
            return;
        }

        // Read file as data URL
        const reader = new FileReader();
        reader.onload = (e) => {
            callback(e.target.result);
        };
        reader.readAsDataURL(file);
    }

    /**
     * Create upload interface
     * @param {string} containerId - Container ID
     * @param {string} currentName - Current user name for initials
     * @param {Function} onUpload - Upload callback
     */
    createUploadInterface(containerId, currentName, onUpload) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const initials = this.getInitials(currentName);
        const gradient = this.getGradient(currentName);

        container.innerHTML = `
            <div class="avatar-upload-container">
                <div class="avatar-preview" id="avatar-preview">
                    <div class="avatar avatar-initials avatar-large" style="background: ${gradient};">
                        <span>${initials}</span>
                    </div>
                </div>
                <input type="file" id="avatar-input" accept="image/*" style="display: none;">
                <div class="avatar-upload-actions">
                    <button type="button" class="btn btn-primary btn-sm" id="upload-avatar-btn">
                        <i data-lucide="upload"></i>
                        <span>Upload Foto</span>
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" id="remove-avatar-btn" style="display: none;">
                        <i data-lucide="trash-2"></i>
                        <span>Hapus</span>
                    </button>
                </div>
            </div>
        `;

        // Initialize icons
        if (typeof lucide !== 'undefined') lucide.createIcons();

        // Event listeners
        const uploadBtn = document.getElementById('upload-avatar-btn');
        const removeBtn = document.getElementById('remove-avatar-btn');
        const input = document.getElementById('avatar-input');
        const preview = document.getElementById('avatar-preview');

        uploadBtn.addEventListener('click', () => input.click());

        input.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            this.upload(file, (dataUrl) => {
                preview.innerHTML = `
                    <div class="avatar avatar-large">
                        <img src="${dataUrl}" alt="Avatar">
                    </div>
                `;
                removeBtn.style.display = 'inline-flex';
                
                if (onUpload) onUpload(dataUrl, file);
                window.toast.success('Foto berhasil diupload!');
            });
        });

        removeBtn.addEventListener('click', () => {
            preview.innerHTML = `
                <div class="avatar avatar-initials avatar-large" style="background: ${gradient};">
                    <span>${initials}</span>
                </div>
            `;
            removeBtn.style.display = 'none';
            input.value = '';
            
            if (onUpload) onUpload(null, null);
            window.toast.info('Foto dihapus');
        });
    }
}

// Create global instance
window.avatarGenerator = new AvatarGenerator();

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AvatarGenerator;
}
