# CarConnect

## Overview

CarConnect is a social media platform specifically designed for car enthusiasts to connect, share, and interact around their passion for automobiles. The platform enables users to create posts, share photos, like and comment on content, and build a community around car culture. The application features a modern, dark-themed UI with vibrant accent colors and focuses on visual content sharing with robust social interaction capabilities.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture
- **Pure JavaScript Architecture**: Uses vanilla JavaScript with ES6+ classes for modular code organization
- **Component-Based Design**: Separate JavaScript modules handle specific functionality (AuthManager, PostManager, CarConnect main class)
- **CSS Custom Properties**: Extensive use of CSS variables for consistent theming and easy maintenance
- **Mobile-First Responsive Design**: Implements responsive navigation and UI components that adapt to different screen sizes
- **Dark Theme System**: Built-in dark theme with neon accent colors optimized for visual appeal

### Authentication System
- **Client-Side Validation**: Real-time form validation with immediate feedback
- **Progressive Enhancement**: Forms work without JavaScript but provide enhanced UX when enabled
- **Dual Authentication Flow**: Supports both login and registration with form switching functionality
- **Password Security Features**: Includes password visibility toggle and validation requirements

### Social Features
- **Interactive Post System**: Full CRUD operations for posts with like, comment, and favorite functionality
- **Real-Time Feedback**: Immediate UI updates for user interactions without page reloads
- **Content Moderation**: Pin/unpin and delete capabilities for content management
- **Modal-Based Interactions**: Comment system uses modal overlays for better UX

### UI/UX Framework
- **Custom Design System**: Built from scratch without external CSS frameworks
- **Animation System**: CSS keyframe animations for smooth transitions and micro-interactions
- **Accessibility Considerations**: Proper focus management and keyboard navigation support
- **File Upload Interface**: Custom file upload components for media sharing

## External Dependencies

### Fonts and Typography
- **Google Fonts**: Inter font family for body text (weights: 300-700)
- **Google Fonts**: Orbitron font family for headers and branding (weights: 400, 700, 900)

### Potential Backend Integration Points
- **Authentication API**: Forms are prepared for server-side authentication handling
- **Post Management API**: JavaScript classes are structured to integrate with RESTful post endpoints
- **File Upload Service**: File upload components ready for server-side media processing
- **Comment System API**: Modal-based comment system designed for real-time data fetching

### Browser Dependencies
- **Modern JavaScript Support**: Requires ES6+ support for class syntax and modern DOM APIs
- **CSS Grid and Flexbox**: Relies on modern CSS layout systems
- **Fetch API**: Prepared for modern AJAX requests (though not currently implemented in visible code)