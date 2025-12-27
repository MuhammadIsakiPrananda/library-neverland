/**
 * QR Code Generator for Books
 * Generate, display, and download QR codes
 */

class QRCodeGenerator {
    constructor() {
        this.qrCode = null;
        this.currentBookId = null;
    }

    /**
     * Generate QR code for a book
     * @param {string} bookId - Book ID
     * @param {string} containerId - Container element ID
     * @param {Object} options - QR code options
     */
    generate(bookId, containerId, options = {}) {
        const {
            size = 200,
            baseUrl = window.location.origin,
            colorDark = '#0d9488',
            colorLight = '#ffffff',
            correctLevel = QRCode.CorrectLevel.H
        } = options;

        this.currentBookId = bookId;
        const container = document.getElementById(containerId);
        
        if (!container) {
            console.error('QR container not found');
            return;
        }

        // Clear previous QR if exists
        container.innerHTML = '';

        // Generate QR code URL
        const qrUrl = `${baseUrl}/books/${bookId}`;

        try {
            this.qrCode = new QRCode(container, {
                text: qrUrl,
                width: size,
                height: size,
                colorDark: colorDark,
                colorLight: colorLight,
                correctLevel: correctLevel
            });

            // Add data attribute for tracking
            container.dataset.bookId = bookId;
            container.dataset.qrUrl = qrUrl;
            
            return this.qrCode;
        } catch (error) {
            console.error('Failed to generate QR code:', error);
            this.showError(container);
        }
    }

    /**
     * Download QR code as PNG
     * @param {string} filename - Output filename
     */
    download(filename = null) {
        const container = document.querySelector('[data-book-id]');
        if (!container) {
            window.toast.error('QR code tidak ditemukan');
            return;
        }

        const canvas = container.querySelector('canvas');
        if (!canvas) {
            window.toast.error('Gagal mengunduh QR code');
            return;
        }

        // Create filename
        const bookId = container.dataset.bookId;
        const finalFilename = filename || `book-qr-${bookId}.png`;

        // Convert canvas to blob and download
        canvas.toBlob((blob) => {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = finalFilename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            
            window.toast.success('QR code berhasil diunduh!');
        });
    }

    /**
     * Print QR code
     */
    print() {
        const container = document.querySelector('[data-book-id]');
        if (!container) {
            window.toast.error('QR code tidak ditemukan');
            return;
        }

        const canvas = container.querySelector('canvas');
        if (!canvas) {
            window.toast.error('Gagal mencetak QR code');
            return;
        }

        // Create print window
        const printWindow = window.open('', '_blank');
        const bookId = container.dataset.bookId;
        const qrUrl = container.dataset.qrUrl;
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Print QR Code - Book ${bookId}</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        min-height: 100vh;
                        margin: 0;
                        padding: 20px;
                    }
                    .qr-print-container {
                        text-align: center;
                        border: 2px solid #0d9488;
                        padding: 30px;
                        border-radius: 10px;
                        background: white;
                    }
                    h1 {
                        color: #0d9488;
                        margin-bottom: 10px;
                        font-size: 24px;
                    }
                    .book-id {
                        color: #64748b;
                        margin-bottom: 20px;
                        font-size: 14px;
                    }
                    img {
                        border: 2px solid #e2e8f0;
                        padding: 10px;
                        background: white;
                    }
                    .qr-url {
                        margin-top: 20px;
                        font-size: 12px;
                        color: #94a3b8;
                        word-break: break-all;
                        max-width: 400px;
                    }
                    @media print {
                        body {
                            padding: 0;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="qr-print-container">
                    <h1>Library Management System</h1>
                    <div class="book-id">Book ID: ${bookId}</div>
                    <img src="${canvas.toDataURL()}" alt="QR Code">
                    <div class="qr-url">${qrUrl}</div>
                </div>
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                            window.close();
                        }, 500);
                    };
                </script>
            </body>
            </html>
        `);
        
        printWindow.document.close();
    }

    /**
     * Generate multiple QR codes for batch printing
     * @param {Array} books - Array of book objects
     */
    generateBatch(books) {
        const printWindow = window.open('', '_blank');
        const baseUrl = window.location.origin;
        
        let html = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Print Book QR Codes</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        padding: 20px;
                    }
                    .qr-grid {
                        display: grid;
                        grid-template-columns: repeat(3, 1fr);
                        gap: 20px;
                    }
                    .qr-item {
                        text-align: center;
                        border: 2px solid #0d9488;
                        padding: 15px;
                        border-radius: 8px;
                        page-break-inside: avoid;
                    }
                    .book-title {
                        font-weight: bold;
                        margin-bottom: 5px;
                        font-size: 13px;
                        color: #0f172a;
                    }
                    .book-details {
                        font-size: 11px;
                        color: #64748b;
                        margin-bottom: 10px;
                    }
                    .qr-placeholder {
                        width: 150px;
                        height: 150px;
                        margin: 0 auto;
                    }
                    @media print {
                        .qr-grid {
                            grid-template-columns: repeat(2, 1fr);
                        }
                    }
                </style>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
            </head>
            <body>
                <h1 style="text-align: center; color: #0d9488;">Library Book QR Codes</h1>
                <div class="qr-grid">
        `;

        books.forEach((book, index) => {
            html += `
                <div class="qr-item">
                    <div class="book-title">${book.title}</div>
                    <div class="book-details">${book.author || ''} | ISBN: ${book.isbn || 'N/A'}</div>
                    <div class="qr-placeholder" id="qr-${index}"></div>
                </div>
            `;
        });

        html += `
                </div>
                <script>
                    ${books.map((book, index) => `
                        new QRCode(document.getElementById('qr-${index}'), {
                            text: '${baseUrl}/books/${book.id}',
                            width: 150,
                            height: 150,
                            colorDark: '#0d9488',
                            colorLight: '#ffffff'
                        });
                    `).join('\n')}
                    
                    setTimeout(function() {
                        window.print();
                    }, 1000);
                </script>
            </body>
            </html>
        `;

        printWindow.document.write(html);
        printWindow.document.close();
    }

    /**
     * Show error message in container
     */
    showError(container) {
        container.innerHTML = `
            <div style="text-align: center; padding: 20px; color: #ef4444;">
                <i data-lucide="alert-circle" style="width: 48px; height: 48px; margin-bottom: 10px;"></i>
                <p>Gagal membuat QR code</p>
            </div>
        `;
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }
}

// Create global instance
window.qrGenerator = new QRCodeGenerator();

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = QRCodeGenerator;
}
