@extends('layouts.app')

@section('title', 'Daftar Anggota - Library Neverland')

@section('breadcrumbs')
    / <span>Anggota</span>
@endsection

@push('styles')
@vite(['resources/css/books-clean.css', 'resources/css/books-modern.css'])
<style>
    /* ============================================
       ULTRA MODERN CLEAN & EYE-CATCHING DESIGN
       Glass Morphism + Premium Animations
       ============================================ */
    
    /* Card Container - Glass Morphism */
    .books-grid-modern .book-item-modern.member-card-modern {
        position: relative;
        overflow: hidden;
        transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        will-change: transform, box-shadow;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.9) 0%, 
                rgba(255, 255, 255, 0.7) 100%),
            linear-gradient(135deg,
                rgba(99, 102, 241, 0.03) 0%,
                rgba(59, 130, 246, 0.05) 100%) !important;
        backdrop-filter: blur(20px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
        border-radius: 1.5rem !important;
        box-shadow: 
            0 8px 32px rgba(31, 38, 135, 0.08),
            0 2px 8px rgba(0, 0, 0, 0.04),
            inset 0 1px 0 rgba(255, 255, 255, 0.6) !important;
    }
    
    /* Animated Border Gradient */
    .books-grid-modern .book-item-modern.member-card-modern::after {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: 1.5rem;
        padding: 2px;
        background: linear-gradient(135deg, 
            rgba(99, 102, 241, 0.4),
            rgba(59, 130, 246, 0.6),
            rgba(147, 51, 234, 0.4));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none;
    }
    
    /* Shine Effect */
    .books-grid-modern .book-item-modern.member-card-modern::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(
            from 0deg,
            transparent 0%,
            rgba(255, 255, 255, 0.15) 10%,
            transparent 20%,
            transparent 80%,
            rgba(255, 255, 255, 0.15) 90%,
            transparent 100%
        );
        animation: rotate 4s linear infinite;
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none;
        z-index: 1;
    }
    
    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .books-grid-modern .book-item-modern.member-card-modern:hover {
        transform: translateY(-16px) scale(1.02) !important;
        box-shadow: 
            0 32px 64px rgba(59, 130, 246, 0.25),
            0 16px 32px rgba(99, 102, 241, 0.2),
            0 0 0 1px rgba(255, 255, 255, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.8) !important;
        border-color: rgba(255, 255, 255, 0.4) !important;
    }
    
    .books-grid-modern .book-item-modern.member-card-modern:hover::after {
        opacity: 1;
    }
    
    .books-grid-modern .book-item-modern.member-card-modern:hover::before {
        opacity: 1;
    }
            0 0 0 1px rgba(59, 130, 246, 0.1) !important;
        border-color: rgba(59, 130, 246, 0.2);
    }
    
    /* Avatar Section - Clean Glass Design */
    .member-card-modern .book-cover-modern.member-avatar-section {
        background: 
            linear-gradient(145deg, 
                rgba(255, 255, 255, 0.4) 0%, 
                rgba(255, 255, 255, 0.1) 100%),
            linear-gradient(145deg,
                rgba(99, 102, 241, 0.08) 0%, 
                rgba(59, 130, 246, 0.12) 50%,
                rgba(147, 51, 234, 0.08) 100%) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 3.5rem 2rem !important;
        position: relative !important;
        overflow: hidden !important;
        border-radius: 1.5rem 1.5rem 0 0 !important;
        height: auto !important;
        min-height: 300px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
    }
    
    /* Animated Background Particles */
    .member-card-modern .book-cover-modern.member-avatar-section::before {
        content: '';
        position: absolute;
        width: 300%;
        height: 300%;
        background: 
            radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.12) 0%, transparent 50%),
            radial-gradient(circle at 50% 50%, rgba(147, 51, 234, 0.1) 0%, transparent 50%);
        animation: particle-float 15s ease-in-out infinite;
        pointer-events: none;
    }
    
    @keyframes particle-float {
        0%, 100% { 
            transform: translate(-50%, -50%) rotate(0deg) scale(1);
            opacity: 0.4;
        }
        33% { 
            transform: translate(-30%, -60%) rotate(120deg) scale(1.1);
            opacity: 0.6;
        }
        66% { 
            transform: translate(-60%, -40%) rotate(240deg) scale(0.9);
            opacity: 0.5;
        }
    }
    
    /* Light Ray Effect */
    .member-card-modern .book-cover-modern.member-avatar-section::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg,
            rgba(255, 255, 255, 0.3) 0%,
            transparent 50%,
            rgba(0, 0, 0, 0.02) 100%);
        pointer-events: none;
    }
    
    /* Avatar Circle - 3D Glass Effect */
    .member-card-modern .member-avatar-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: 
            linear-gradient(145deg, 
                rgba(255, 255, 255, 0.25) 0%,
                rgba(255, 255, 255, 0.05) 100%),
            linear-gradient(145deg, 
                #667eea 0%, 
                #4f46e5 20%,
                #3b82f6 40%, 
                #2563eb 60%,
                #6366f1 80%,
                #764ba2 100%) !important;
        backdrop-filter: blur(10px) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: white !important;
        box-shadow: 
            0 20px 60px rgba(59, 130, 246, 0.4),
            0 8px 24px rgba(99, 102, 241, 0.3),
            0 0 0 6px rgba(255, 255, 255, 0.15),
            0 0 0 12px rgba(255, 255, 255, 0.08),
            inset 0 -10px 30px rgba(0, 0, 0, 0.1),
            inset 0 10px 30px rgba(255, 255, 255, 0.2) !important;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 2;
        transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        animation: gentle-float 6s ease-in-out infinite;
    }
    
    @keyframes gentle-float {
        0%, 100% { 
            transform: translateY(0) scale(1);
        }
        50% { 
            transform: translateY(-12px) scale(1.02);
        }
    }
    
    .member-card-modern:hover .member-avatar-circle {
        transform: translateY(-8px) scale(1.12) !important;
        box-shadow: 
            0 32px 80px rgba(59, 130, 246, 0.6),
            0 16px 40px rgba(99, 102, 241, 0.4),
            0 0 0 8px rgba(255, 255, 255, 0.25),
            0 0 0 16px rgba(255, 255, 255, 0.12),
            inset 0 -10px 40px rgba(0, 0, 0, 0.15),
            inset 0 10px 40px rgba(255, 255, 255, 0.3) !important;
        animation: none !important;
    }
    
    /* Status Badge - Modern Pill Design */
    .member-card-modern .member-status-badge {
        padding: 0.75rem 1.5rem !important;
        border-radius: 3rem !important;
        font-size: 0.75rem !important;
        font-weight: 800 !important;
        letter-spacing: 1px !important;
        text-transform: uppercase !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.625rem !important;
        position: relative;
        z-index: 3;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        border: 2px solid rgba(255, 255, 255, 0.4) !important;
        backdrop-filter: blur(10px) !important;
    }
    
    .member-card-modern .member-status-badge.active {
        background: 
            linear-gradient(135deg, 
                rgba(16, 185, 129, 0.9) 0%, 
                rgba(52, 211, 153, 0.85) 100%) !important;
        color: white !important;
        box-shadow: 
            0 8px 24px rgba(16, 185, 129, 0.4),
            0 0 0 4px rgba(16, 185, 129, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.4) !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .member-card-modern .member-status-badge.inactive {
        background: 
            linear-gradient(135deg, 
                rgba(239, 68, 68, 0.9) 0%, 
                rgba(248, 113, 113, 0.85) 100%) !important;
        color: white !important;
        box-shadow: 
            0 8px 24px rgba(239, 68, 68, 0.4),
            0 0 0 4px rgba(239, 68, 68, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.4) !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .member-card-modern:hover .member-status-badge {
        transform: translateY(-4px) scale(1.08) !important;
        box-shadow: 
            0 12px 32px rgba(59, 130, 246, 0.5),
            0 0 0 6px rgba(59, 130, 246, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.5) !important;
    }
    
    /* Member Code Badge - Glass Design */
    .member-card-modern .book-category-badge.member-code-badge {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.15) 0%, 
                rgba(255, 255, 255, 0.05) 100%),
            radial-gradient(circle at 100% 0%, 
                rgba(99, 102, 241, 0.2) 0%,
                transparent 50%) !important;
        backdrop-filter: blur(16px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(16px) saturate(180%) !important;
        color: #3b82f6 !important;
        font-family: 'SF Mono', 'Monaco', 'Courier New', monospace !important;
        font-weight: 900 !important;
        font-size: 0.875rem !important;
        letter-spacing: 2px !important;
        border: 2px solid rgba(99, 102, 241, 0.3) !important;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        box-shadow: 
            0 6px 20px rgba(59, 130, 246, 0.25),
            0 0 0 1px rgba(255, 255, 255, 0.2) inset !important;
        position: relative;
        overflow: hidden;
        padding: 0.625rem 1.25rem !important;
        border-radius: 1rem !important;
    }
    
    .member-card-modern .book-category-badge.member-code-badge::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(
            from 45deg,
            transparent 0%,
            rgba(255, 255, 255, 0.3) 25%,
            transparent 50%
        );
        animation: rotate 3s linear infinite;
    }
    
    .member-card-modern:hover .book-category-badge.member-code-badge {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.25) 0%, 
                rgba(255, 255, 255, 0.1) 100%),
            radial-gradient(circle at 100% 0%, 
                rgba(99, 102, 241, 0.3) 0%,
                transparent 50%) !important;
        border-color: rgba(99, 102, 241, 0.5) !important;
        transform: translateY(-4px) scale(1.05) !important;
        box-shadow: 
            0 10px 32px rgba(59, 130, 246, 0.4),
            0 0 0 1px rgba(255, 255, 255, 0.3) inset !important;
    }
    
    /* Member Details - Premium Glass Typography */
    .member-card-modern .book-details-modern .book-title-modern {
        font-size: 1.375rem !important;
        font-weight: 900 !important;
        color: var(--text-primary) !important;
        margin: 1.25rem 0 !important;
        line-height: 1.3 !important;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        background: linear-gradient(135deg, 
            #1e293b 0%,
            #3b82f6 50%,
            #6366f1 100%) !important;
        -webkit-background-clip: text !important;
        background-clip: text !important;
        -webkit-text-fill-color: transparent !important;
        filter: drop-shadow(0 2px 12px rgba(59, 130, 246, 0.3));
        position: relative;
    }
    
    .member-card-modern:hover .book-details-modern .book-title-modern {
        transform: translateY(-2px) !important;
        filter: drop-shadow(0 4px 16px rgba(59, 130, 246, 0.5));
    }
    
    .member-card-modern .book-details-modern .book-author-modern,
    .member-card-modern .book-details-modern .book-publisher-modern,
    .member-card-modern .book-details-modern .book-isbn-modern {
        font-size: 0.9375rem !important;
        color: var(--text-secondary) !important;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        font-weight: 600 !important;
        line-height: 1.6 !important;
    }
    
    .member-card-modern:hover .book-details-modern .book-author-modern,
    .member-card-modern:hover .book-details-modern .book-publisher-modern,
    .member-card-modern:hover .book-details-modern .book-isbn-modern {
        color: #3b82f6 !important;
        transform: translateX(6px) !important;
        font-weight: 700 !important;
    }
    
    /* Overlay Buttons - Glass Morphism Design */
    .member-card-modern .book-cover-overlay .overlay-btn.overlay-btn-view {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.2) 0%, 
                rgba(255, 255, 255, 0.1) 100%),
            linear-gradient(135deg, 
                rgba(59, 130, 246, 0.9) 0%,
                rgba(37, 99, 235, 0.95) 100%) !important;
        backdrop-filter: blur(12px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(12px) saturate(180%) !important;
        color: white !important;
        border: 2px solid rgba(255, 255, 255, 0.3) !important;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        position: relative;
        overflow: hidden;
        box-shadow: 
            0 8px 24px rgba(59, 130, 246, 0.4),
            0 0 0 1px rgba(255, 255, 255, 0.2) inset !important;
    }
    
    .member-card-modern .book-cover-overlay .overlay-btn.overlay-btn-view::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: radial-gradient(
            circle, 
            rgba(255, 255, 255, 0.4) 0%,
            rgba(255, 255, 255, 0.1) 50%,
            transparent 100%
        );
        transform: translate(-50%, -50%);
        transition: width 0.6s cubic-bezier(0.34, 1.56, 0.64, 1), 
                    height 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    .member-card-modern .book-cover-overlay .overlay-btn.overlay-btn-view:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .member-card-modern .book-cover-overlay .overlay-btn.overlay-btn-view:hover {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.3) 0%, 
                rgba(255, 255, 255, 0.15) 100%),
            linear-gradient(135deg, 
                rgba(37, 99, 235, 0.95) 0%,
                rgba(29, 78, 216, 1) 100%) !important;
        transform: translateY(-6px) scale(1.08) !important;
        box-shadow: 
            0 16px 40px rgba(59, 130, 246, 0.6),
            0 0 0 4px rgba(59, 130, 246, 0.2),
            0 0 0 1px rgba(255, 255, 255, 0.3) inset !important;
        border-color: rgba(255, 255, 255, 0.5) !important;
    }
    
    /* Status Pills - Glass Morphism Design */
    .member-card-modern .status-pill.status-info {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.15) 0%, 
                rgba(255, 255, 255, 0.05) 100%),
            linear-gradient(135deg, 
                rgba(99, 102, 241, 0.2) 0%,
                rgba(59, 130, 246, 0.25) 100%) !important;
        backdrop-filter: blur(12px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(12px) saturate(180%) !important;
        color: #3b82f6 !important;
        border: 2px solid rgba(59, 130, 246, 0.4) !important;
        font-weight: 800 !important;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        position: relative;
        overflow: hidden;
        box-shadow: 
            0 4px 16px rgba(59, 130, 246, 0.25),
            0 0 0 1px rgba(255, 255, 255, 0.2) inset !important;
    }
    
    .member-card-modern .status-pill.status-info::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(
            from 0deg,
            transparent 0%,
            rgba(255, 255, 255, 0.3) 25%,
            transparent 50%
        );
        animation: rotate 3s linear infinite;
    }
    
    .member-card-modern .status-pill.status-info:hover {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.25) 0%, 
                rgba(255, 255, 255, 0.1) 100%),
            linear-gradient(135deg, 
                rgba(99, 102, 241, 0.3) 0%,
                rgba(59, 130, 246, 0.35) 100%) !important;
        border-color: rgba(59, 130, 246, 0.6) !important;
        transform: translateY(-4px) scale(1.05) !important;
        box-shadow: 
            0 8px 24px rgba(59, 130, 246, 0.4),
            0 0 0 4px rgba(59, 130, 246, 0.15),
            0 0 0 1px rgba(255, 255, 255, 0.3) inset !important;
    }
    
    .member-card-modern .status-pill.status-success {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.15) 0%, 
                rgba(255, 255, 255, 0.05) 100%),
            linear-gradient(135deg, 
                rgba(16, 185, 129, 0.2) 0%,
                rgba(52, 211, 153, 0.25) 100%) !important;
        backdrop-filter: blur(12px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(12px) saturate(180%) !important;
        color: #10b981 !important;
        border: 2px solid rgba(16, 185, 129, 0.4) !important;
        font-weight: 800 !important;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        position: relative;
        overflow: hidden;
        box-shadow: 
            0 4px 16px rgba(16, 185, 129, 0.25),
            0 0 0 1px rgba(255, 255, 255, 0.2) inset !important;
    }
    
    .member-card-modern .status-pill.status-success::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(
            from 45deg,
            transparent 0%,
            rgba(255, 255, 255, 0.3) 25%,
            transparent 50%
        );
        animation: rotate 3s linear infinite;
    }
    
    .member-card-modern .status-pill.status-success:hover {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.25) 0%, 
                rgba(255, 255, 255, 0.1) 100%),
            linear-gradient(135deg, 
                rgba(16, 185, 129, 0.3) 0%,
                rgba(52, 211, 153, 0.35) 100%) !important;
        border-color: rgba(16, 185, 129, 0.6) !important;
        transform: translateY(-4px) scale(1.05) !important;
        box-shadow: 
            0 8px 24px rgba(16, 185, 129, 0.4),
            0 0 0 4px rgba(16, 185, 129, 0.15),
            0 0 0 1px rgba(255, 255, 255, 0.3) inset !important;
    }
    
    /* Stock Modern - Premium Enhanced */
    .member-card-modern .book-stock-modern {
        background: linear-gradient(145deg, 
            rgba(59, 130, 246, 0.04) 0%, 
            rgba(147, 51, 234, 0.04) 50%,
            rgba(99, 102, 241, 0.04) 100%);
        border: 2px solid rgba(59, 130, 246, 0.12);
        padding: 1rem;
        border-radius: 0.875rem;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
    }
    
    .member-card-modern .book-stock-modern::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(145deg,
            rgba(59, 130, 246, 0.08),
            rgba(147, 51, 234, 0.08));
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    
    .member-card-modern:hover .book-stock-modern {
        background: linear-gradient(145deg, 
            rgba(59, 130, 246, 0.08) 0%, 
            rgba(147, 51, 234, 0.08) 50%,
            rgba(99, 102, 241, 0.08) 100%);
        border-color: rgba(59, 130, 246, 0.25);
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
    }
    
    .member-card-modern:hover .book-stock-modern::before {
        opacity: 1;
    }
    
    /* Icon Enhancements - Premium */
    .member-card-modern i[data-lucide] {
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }
    
    .member-card-modern:hover i[data-lucide] {
        transform: scale(1.15) rotate(5deg);
        filter: 
            drop-shadow(0 4px 8px rgba(59, 130, 246, 0.3))
            brightness(1.3);
    }
    
    /* ============================================
       DARK MODE - GLASS MORPHISM
       ============================================ */
    
    [data-theme="dark"] .books-grid-modern .book-item-modern.member-card-modern {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.05) 0%, 
                rgba(255, 255, 255, 0.02) 100%),
            linear-gradient(145deg, 
                rgba(30, 41, 59, 0.9) 0%, 
                rgba(15, 23, 42, 0.95) 100%) !important;
        backdrop-filter: blur(20px) saturate(180%) !important;
        border-color: rgba(99, 102, 241, 0.2) !important;
    }
    
    [data-theme="dark"] .books-grid-modern .book-item-modern.member-card-modern:hover {
        box-shadow: 
            0 32px 80px rgba(59, 130, 246, 0.35),
            0 16px 48px rgba(99, 102, 241, 0.3),
            0 0 0 1px rgba(99, 102, 241, 0.3) !important;
        border-color: rgba(99, 102, 241, 0.4) !important;
    }
    
    [data-theme="dark"] .member-card-modern .book-cover-modern.member-avatar-section {
        background: 
            linear-gradient(145deg, 
                rgba(255, 255, 255, 0.08) 0%,
                rgba(255, 255, 255, 0.03) 100%),
            linear-gradient(145deg, 
                rgba(30, 58, 138, 0.2) 0%, 
                rgba(59, 130, 246, 0.25) 30%,
                rgba(91, 33, 182, 0.2) 60%,
                rgba(124, 58, 237, 0.25) 100%) !important;
        backdrop-filter: blur(16px) saturate(180%) !important;
    }
    
    [data-theme="dark"] .member-card-modern .member-avatar-circle {
        background: 
            linear-gradient(145deg, 
                rgba(255, 255, 255, 0.15) 0%,
                rgba(255, 255, 255, 0.05) 100%),
            linear-gradient(145deg, 
                #5b21b6 0%, 
                #4338ca 25%,
                #2563eb 50%, 
                #6366f1 75%,
                #7c3aed 100%) !important;
        box-shadow: 
            0 24px 72px rgba(99, 102, 241, 0.5),
            0 12px 32px rgba(124, 58, 237, 0.4),
            0 0 0 6px rgba(255, 255, 255, 0.1),
            0 0 0 12px rgba(255, 255, 255, 0.05),
            inset 0 -10px 30px rgba(0, 0, 0, 0.3),
            inset 0 10px 30px rgba(255, 255, 255, 0.15) !important;
    }
    
    [data-theme="dark"] .member-card-modern:hover .member-avatar-circle {
        box-shadow: 
            0 40px 96px rgba(99, 102, 241, 0.7),
            0 20px 56px rgba(124, 58, 237, 0.5),
            0 0 0 8px rgba(255, 255, 255, 0.15),
            0 0 0 16px rgba(255, 255, 255, 0.08),
            inset 0 -10px 40px rgba(0, 0, 0, 0.4),
            inset 0 10px 40px rgba(255, 255, 255, 0.2) !important;
    }
    
    [data-theme="dark"] .member-card-modern .book-details-modern .book-title-modern {
        background: linear-gradient(135deg, 
            #f1f5f9 0%,
            #60a5fa 50%,
            #a78bfa 100%) !important;
        -webkit-background-clip: text !important;
        background-clip: text !important;
        -webkit-text-fill-color: transparent !important;
        filter: drop-shadow(0 2px 16px rgba(99, 102, 241, 0.4));
    }
    
    [data-theme="dark"] .member-card-modern:hover .book-details-modern .book-title-modern {
        filter: drop-shadow(0 4px 20px rgba(99, 102, 241, 0.6));
    }
    
    [data-theme="dark"] .member-card-modern .member-status-badge.active {
        background: 
            linear-gradient(135deg, 
                rgba(5, 150, 105, 0.95) 0%, 
                rgba(16, 185, 129, 0.95) 50%,
                rgba(52, 211, 153, 0.9) 100%) !important;
        box-shadow: 
            0 8px 32px rgba(16, 185, 129, 0.5),
            0 0 0 4px rgba(16, 185, 129, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
    }
    
    [data-theme="dark"] .member-card-modern .member-status-badge.inactive {
        background: 
            linear-gradient(135deg, 
                rgba(220, 38, 38, 0.95) 0%, 
                rgba(239, 68, 68, 0.95) 50%,
                rgba(248, 113, 113, 0.9) 100%) !important;
        box-shadow: 
            0 8px 32px rgba(239, 68, 68, 0.5),
            0 0 0 4px rgba(239, 68, 68, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
    }
    
    [data-theme="dark"] .member-card-modern .book-category-badge.member-code-badge {
        background: 
            linear-gradient(135deg, 
                rgba(255, 255, 255, 0.12) 0%, 
                rgba(255, 255, 255, 0.06) 100%),
            linear-gradient(135deg, 
                rgba(30, 58, 138, 0.4) 0%,
                rgba(59, 130, 246, 0.45) 100%) !important;
        backdrop-filter: blur(16px) saturate(180%) !important;
        color: #60a5fa !important;
        border-color: rgba(59, 130, 246, 0.5) !important;
        box-shadow: 
            0 6px 24px rgba(59, 130, 246, 0.3),
            0 0 0 1px rgba(255, 255, 255, 0.15) inset !important;
    }
    
    [data-theme="dark"] .member-card-modern:hover .member-code-badge {
        background: linear-gradient(145deg, 
            rgba(30, 58, 138, 0.4) 0%, 
            rgba(59, 130, 246, 0.45) 50%,
            rgba(91, 33, 182, 0.4) 100%);
        border-color: rgba(59, 130, 246, 0.6);
        box-shadow: 
            0 8px 28px rgba(59, 130, 246, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="dark"] .status-pill.status-info {
        background: linear-gradient(145deg, 
            rgba(30, 58, 138, 0.3) 0%, 
            rgba(59, 130, 246, 0.35) 50%,
            rgba(91, 33, 182, 0.3) 100%);
        color: #60a5fa;
        border-color: rgba(59, 130, 246, 0.5);
    }
    
    [data-theme="dark"] .status-pill.status-info:hover {
        background: linear-gradient(145deg, 
            rgba(30, 58, 138, 0.4) 0%, 
            rgba(59, 130, 246, 0.45) 50%,
            rgba(91, 33, 182, 0.4) 100%);
        border-color: rgba(59, 130, 246, 0.7);
        box-shadow: 
            0 8px 25px rgba(59, 130, 246, 0.45),
            0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    
    [data-theme="dark"] .status-pill.status-success {
        background: linear-gradient(145deg, 
            rgba(5, 150, 105, 0.3) 0%, 
            rgba(16, 185, 129, 0.35) 50%,
            rgba(52, 211, 153, 0.3) 100%);
        color: #34d399;
        border-color: rgba(16, 185, 129, 0.5);
    }
    
    [data-theme="dark"] .status-pill.status-success:hover {
        background: linear-gradient(145deg, 
            rgba(5, 150, 105, 0.4) 0%, 
            rgba(16, 185, 129, 0.45) 50%,
            rgba(52, 211, 153, 0.4) 100%);
        border-color: rgba(16, 185, 129, 0.7);
        box-shadow: 
            0 8px 25px rgba(16, 185, 129, 0.45),
            0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    
    [data-theme="dark"] .book-stock-modern {
        background: linear-gradient(145deg, 
            rgba(30, 58, 138, 0.1) 0%, 
            rgba(91, 33, 182, 0.1) 50%,
            rgba(59, 130, 246, 0.1) 100%);
        border-color: rgba(59, 130, 246, 0.2);
    }
    
    [data-theme="dark"] .member-card-modern:hover .book-stock-modern {
        background: linear-gradient(145deg, 
            rgba(30, 58, 138, 0.2) 0%, 
            rgba(91, 33, 182, 0.2) 50%,
            rgba(59, 130, 246, 0.2) 100%);
        border-color: rgba(59, 130, 246, 0.35);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.25);
    }
</style>
@endpush

@section('content')

<div class="dashboard-container">
    {{-- Header --}}
    <div class="welcome-header">
        <div class="welcome-content">
            <h1 class="welcome-title">👥 Daftar Anggota</h1>
            <p class="welcome-subtitle">Kelola dan pantau seluruh anggota perpustakaan</p>
        </div>
        <div class="welcome-actions">
            <button class="action-btn" onclick="window.location.reload()" title="Refresh">
                <i data-lucide="refresh-cw"></i>
            </button>
            <a href="{{ route('members.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                <i data-lucide="user-plus" style="width: 18px; height: 18px;"></i>
                <span>Tambah Anggota</span>
            </a>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="quick-stats">
        @php
            $activeCount = $members->where('status', 'active')->count();
            $inactiveCount = $members->where('status', 'inactive')->count();
            $membersWithBorrowings = $members->filter(function($member) {
                return $member->active_borrowings_count > 0;
            })->count();
        @endphp

        {{-- Total Members --}}
        <div class="stat-box stat-blue">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="users"></i>
                </div>
                @if($members->total() > 0)
                    <div class="stat-badge">
                        <i data-lucide="user-check"></i>
                        <span>{{ $activeCount }} aktif</span>
                    </div>
                @endif
            </div>
            <div class="stat-body">
                <div class="stat-label">Total Anggota</div>
                <div class="stat-number">{{ number_format($members->total()) }}</div>
                <div class="stat-description">Terdaftar dalam sistem</div>
            </div>
        </div>

        {{-- Active Members --}}
        <div class="stat-box stat-green">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="user-check"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Anggota Aktif</div>
                <div class="stat-number">{{ number_format($activeCount) }}</div>
                <div class="stat-description">Dapat meminjam buku</div>
            </div>
        </div>

        {{-- Members with Borrowings --}}
        <div class="stat-box stat-purple">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="book-open"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Sedang Meminjam</div>
                <div class="stat-number">{{ number_format($membersWithBorrowings) }}</div>
                <div class="stat-description">Memiliki pinjaman aktif</div>
            </div>
        </div>

        {{-- Inactive Members --}}
        <div class="stat-box stat-yellow">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="user-x"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Tidak Aktif</div>
                <div class="stat-number">{{ number_format($inactiveCount) }}</div>
                <div class="stat-description">Anggota non-aktif</div>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="modern-card">
        <div class="card-header-modern">
            <div class="header-icon">
                <i data-lucide="search"></i>
            </div>
            <div class="header-content">
                <h3 class="card-title-modern">Pencarian Anggota</h3>
                <p class="card-subtitle-modern">Temukan anggota dengan mudah dan cepat</p>
            </div>
        </div>
        <div class="card-body-modern">
            <form method="GET" action="{{ route('members.index') }}" class="search-filter-form" id="searchForm">
                <div class="form-row">
                    {{-- Search Input --}}
                    <div class="form-group flex-1">
                        <label class="form-label" for="searchInput">
                            <i data-lucide="search"></i>
                            <span>Pencarian</span>
                        </label>
                        <input 
                            type="text" 
                            id="searchInput"
                            name="search" 
                            class="form-control" 
                            placeholder="Cari nama, kode anggota, email, atau telepon..." 
                            value="{{ request('search') }}"
                            autocomplete="off">
                    </div>
                    
                    {{-- Status Filter --}}
                    <div class="form-group">
                        <label class="form-label" for="statusFilter">
                            <i data-lucide="filter"></i>
                            <span>Status</span>
                        </label>
                        <select name="status" id="statusFilter" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>
                </div>
                
                {{-- Action Buttons --}}
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="search"></i>
                        <span>Cari Anggota</span>
                    </button>
                    
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('members.index') }}" class="btn btn-secondary">
                            <i data-lucide="rotate-ccw"></i>
                            <span>Reset Filter</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Members List --}}
    @if($members->count() > 0)
        <div class="modern-card">
            {{-- Card Header --}}
            <div class="card-header-modern">
                <div class="header-icon">
                    <i data-lucide="users"></i>
                </div>
                <div class="header-content">
                    <h3 class="card-title-modern">Daftar Anggota</h3>
                    <p class="card-subtitle-modern">
                        {{ number_format($members->count()) }} dari {{ number_format($members->total()) }} anggota
                        @if(request()->hasAny(['search', 'status']))
                            • <span style="color: var(--primary-light);">Terfilter</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="card-body-modern">
                <div class="books-grid-modern">
                    @foreach($members as $member)
                        <div class="book-item-modern member-card-modern" data-member-id="{{ $member->id }}">
                            {{-- Avatar Section --}}
                            <div class="book-cover-modern member-avatar-section">
                                <div class="member-avatar-circle">
                                    <i data-lucide="user" style="width: 48px; height: 48px;"></i>
                                </div>
                                
                                {{-- Status Badge --}}
                                @if($member->status == 'active')
                                    <div class="member-status-badge active">
                                        <i data-lucide="check-circle"></i>
                                        <span>Aktif</span>
                                    </div>
                                @else
                                    <div class="member-status-badge inactive">
                                        <i data-lucide="x-circle"></i>
                                        <span>Tidak Aktif</span>
                                    </div>
                                @endif
                                
                                {{-- Hover Overlay Actions --}}
                                <div class="book-cover-overlay">
                                    <div class="overlay-actions">
                                        <a href="{{ route('members.show', $member) }}" 
                                           class="overlay-btn overlay-btn-view"
                                           title="Lihat Detail">
                                            <i data-lucide="eye"></i>
                                            <span>Detail</span>
                                        </a>
                                        
                                        <a href="{{ route('members.edit', $member) }}" 
                                           class="overlay-btn overlay-btn-edit"
                                           title="Edit">
                                            <i data-lucide="edit-3"></i>
                                            <span>Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('members.destroy', $member) }}" 
                                              method="POST" 
                                              class="inline-form"
                                              onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="overlay-btn overlay-btn-danger"
                                                    title="Hapus">
                                                <i data-lucide="trash-2"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Member Details --}}
                            <div class="book-details-modern">
                                {{-- Member Code --}}
                                <div class="book-category-badge member-code-badge">
                                    <i data-lucide="hash"></i>
                                    <span>{{ $member->member_code }}</span>
                                </div>
                                
                                {{-- Name --}}
                                <h4 class="book-title-modern">{{ $member->name }}</h4>
                                
                                {{-- Email --}}
                                <p class="book-author-modern">
                                    <i data-lucide="mail"></i>
                                    <span>{{ $member->email }}</span>
                                </p>
                                
                                {{-- Phone --}}
                                <p class="book-publisher-modern">
                                    <i data-lucide="phone"></i>
                                    <span>{{ $member->phone }}</span>
                                </p>
                                
                                {{-- Address --}}
                                <p class="book-isbn-modern">
                                    <i data-lucide="map-pin"></i>
                                    <span>{{ Str::limit($member->address, 40) }}</span>
                                </p>
                                
                                {{-- Join Date --}}
                                <p class="book-publisher-modern">
                                    <i data-lucide="calendar"></i>
                                    <span>Bergabung: {{ $member->join_date->format('d M Y') }}</span>
                                </p>
                                
                                {{-- Stats --}}
                                <div class="book-stock-modern">
                                    <div class="stock-item">
                                        <span class="stock-label">Pinjaman</span>
                                        <span class="stock-value stock-borrowed">{{ $member->active_borrowings_count }}</span>
                                    </div>
                                    <div class="stock-divider"></div>
                                    <div class="stock-item">
                                        <span class="stock-label">Status</span>
                                        @if($member->status == 'active')
                                            <span class="stock-value stock-available">Aktif</span>
                                        @else
                                            <span class="stock-value">Nonaktif</span>
                                        @endif
                                    </div>
                                </div>
                                
                                {{-- Borrowing Status --}}
                                @if($member->active_borrowings_count > 0)
                                    <span class="status-pill status-info">
                                        <i data-lucide="book-open"></i>
                                        <span>{{ $member->active_borrowings_count }} Peminjaman</span>
                                    </span>
                                @else
                                    <span class="status-pill status-success">
                                        <i data-lucide="check-circle"></i>
                                        <span>Tidak Ada Pinjaman</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Pagination --}}
                @if($members->hasPages())
                    <div class="pagination-wrapper">
                        {{ $members->links() }}
                    </div>
                @endif
            </div>
        </div>

    {{-- Empty State --}}
    @else
        <div class="modern-card">
            <div class="card-body-modern">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i data-lucide="user-x"></i>
                    </div>
                    
                    <h3 class="empty-title">
                        @if(request()->hasAny(['search', 'status']))
                            Tidak Ada Hasil
                        @else
                            Belum Ada Anggota
                        @endif
                    </h3>
                    
                    <p class="empty-description">
                        @if(request()->hasAny(['search', 'status']))
                            Tidak ditemukan anggota yang sesuai. Coba ubah kata kunci pencarian.
                        @else
                            Mulai tambahkan anggota pertama untuk membangun database anggota perpustakaan.
                        @endif
                    </p>
                    
                    <div class="empty-actions">
                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('members.index') }}" class="btn btn-primary">
                                <i data-lucide="refresh-ccw"></i>
                                <span>Lihat Semua</span>
                            </a>
                        @else
                            <a href="{{ route('members.create') }}" class="btn btn-primary">
                                <i data-lucide="user-plus"></i>
                                <span>Tambah Anggota</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
