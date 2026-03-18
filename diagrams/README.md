# Smart Ecotourism - PlantUML Diagrams

This directory contains comprehensive PlantUML diagrams documenting the Smart Ecotourism system architecture, use cases, and flows.

## How to View These Diagrams

### Option 1: Online PlantUML Editor
1. Visit https://www.plantuml.com/plantuml/uml/
2. Copy-paste the content of any `.puml` file
3. View the rendered diagram

### Option 2: VS Code with PlantUML Extension
1. Install "PlantUML" extension by jebbs
2. Open any `.puml` file
3. Press `Alt+D` to preview

### Option 3: Generate PNG/SVG
```bash
# Using PlantUML CLI (requires Java)
java -jar plantuml.jar 01-overall-system.puml
```

### Option 4: GitHub Rendering
PlantUML diagrams are natively rendered in GitHub markdown files. Include in README.md:
```markdown
![diagram name](diagrams/01-overall-system.puml)
```

---

## Diagram Index

### 1. System Overview

#### **01-overall-system.puml**
- **Type**: Use Case Diagram
- **Purpose**: High-level overview of the entire Smart Ecotourism system
- **Content**:
  - Three main actors: Tourist, Admin, Stakeholder
  - 22 major use cases organized by role
  - Relationships and include/extend dependencies
  - Core vs. role-specific functionalities
- **Use For**: System requirements presentation, stakeholder communication

---

### 2. Authentication & Authorization

#### **02-authentication.puml**
- **Type**: Use Case Diagram
- **Purpose**: Authentication and user registration flows
- **Content**:
  - User registration (tourist, admin, stakeholder)
  - Login mechanisms (regular, Google OAuth)
  - Password reset flow
  - Session management
  - Supporting operations (credential validation, token generation)
- **Use For**: Security architecture, auth implementation planning

---

### 3. Admin Features

#### **03-admin-features.puml**
- **Type**: Use Case Diagram
- **Purpose**: Administrative management operations
- **Content**:
  - Dashboard overview
  - Destination management (CRUD operations)
  - Virtual tour management
  - Educational content management
  - User role management
  - Supporting validations and asset processing
- **Use For**: Admin panel development, content management system design

---

### 4. Tourist Features

#### **04-tourist-features.puml**
- **Type**: Use Case Diagram
- **Purpose**: All features available to tourist users
- **Content**:
  - Destination browsing and exploration
  - Virtual tour experience
  - Educational content consumption
  - Event registration
  - Volunteer activity participation
  - Environmental report viewing
  - Interactive map usage
  - Personal dashboard
  - Profile management
  - Search, filter, sort capabilities
- **Use For**: Frontend feature implementation, tourist user flow design

---

### 5. Stakeholder Features

#### **05-stakeholder-features.puml**
- **Type**: Use Case Diagram
- **Purpose**: Features for stakeholders (NGOs, tourism operators, conservationists)
- **Content**:
  - Stakeholder dashboard
  - Tourism event creation and management
  - Conservation activity creation and progress tracking
  - Environmental report submission
  - Destination management (stakeholder perspective)
  - Content validation interface
  - Validation history review
  - Data export (PDF/Excel)
  - Supporting validations and notifications
- **Use For**: Stakeholder portal development, content workflow design

---

### 6. Shared Features

#### **06-shared-features.puml**
- **Type**: Use Case Diagram
- **Purpose**: Cross-platform features used by all user types
- **Content**:
  - Global search functionality
  - Advanced filtering and sorting
  - Notification system (multi-channel)
  - Responsive design support
  - Error handling and validation
  - User feedback mechanisms
  - Performance optimizations
- **Use For**: Platform-wide feature implementation, UX/UI design

---

### 7. Activity Diagrams (Legacy)

> **Note**: For the new, comprehensive, and detailed activity diagrams, please refer to the **[Detailed Activity Diagrams Documentation](ACTIVITY_DIAGRAMS_README.md)** in the `activity-diagrams/` folder.

#### **07-activity-tourist-registration.puml**
- **Type**: Activity Diagram
- **Purpose**: Step-by-step user registration process
- **Content**:
  - Registration form flow
  - Input validation
  - Email uniqueness check
  - Password hashing
  - Account creation
  - Success confirmation
- **Use For**: Frontend form implementation, validation logic design

#### **08-activity-event-registration.puml**
- **Type**: Activity Diagram
- **Purpose**: Event registration and confirmation process
- **Content**:
  - Event browsing and selection
  - Authentication check
  - Event detail viewing
  - Capacity validation
  - Duplicate registration prevention
  - Confirmation dialog
  - Database updates
  - Notification triggers
  - Stakeholder alerts
- **Use For**: Event management feature development

#### **09-activity-content-validation.puml**
- **Type**: Activity Diagram
- **Purpose**: Content submission and validation workflow
- **Content**:
  - Content submission by stakeholder
  - Input validation
  - Status transitions (draft → pending → published)
  - Validator review options
  - Approval/rejection/change request decisions
  - Notification dispatch
  - Validation history recording
  - Resubmission cycle
- **Use For**: Content moderation workflow implementation

#### **10-activity-virtual-tour.puml**
- **Type**: Activity Diagram
- **Purpose**: Complete virtual tour user experience
- **Content**:
  - Tour discovery and launch
  - 3D model loading
  - Interactive navigation
  - Hotspot interactions
  - Progress tracking
  - Completion process
  - Achievement generation
  - Certificate/badge award
  - Social sharing options
- **Use For**: Virtual tour feature development, UX design

---

### 8. Sequence Diagrams

#### **11-sequence-login.puml**
- **Type**: Sequence Diagram
- **Purpose**: Authentication sequence during user login
- **Content**:
  - Tourist initiates login
  - Controller routes to Auth Guard
  - Database user lookup
  - Password validation (bcrypt comparison)
  - Role checking
  - Session token generation
  - Session storage
  - Cookie setting
  - Dashboard redirect based on role
- **Use For**: Backend authentication implementation, security review

#### **12-sequence-event-registration.puml**
- **Type**: Sequence Diagram
- **Purpose**: Event registration process interactions
- **Content**:
  - Tourist submits registration
  - Event availability check
  - Capacity validation
  - Duplicate registration prevention
  - EventParticipant record creation
  - Database updates
  - Tourist notification (email + in-app)
  - Stakeholder notification of new participant
  - Confirmation response
- **Use For**: Backend event management implementation

#### **13-sequence-content-validation.puml**
- **Type**: Sequence Diagram
- **Purpose**: Content validation workflow interactions
- **Content**:
  - Validator retrieves pending content
  - Content detail viewing
  - Validation history review
  - Approval process
  - Rejection process
  - Change request process
  - Email notifications with context
  - In-app notifications
  - Validation history logging
- **Use For**: Validation system implementation, notification architecture

---

### 9. Data Model

#### **14-class-diagram.puml**
- **Type**: Class/Entity Diagram
- **Purpose**: Database schema and object relationships
- **Content**:
  - User entity (with role-based methods)
  - Destination entity and relationships
  - VirtualTour and TourSpot entities
  - EducationalContent entity
  - TourismEvent and EventParticipant entities
  - ConservationActivity and Volunteer entities
  - EnvironmentalReport entity
  - Asset entity for file management
  - UserVirtualTourPivot (many-to-many relationship)
  - All relationships and cardinalities documented
  - Key methods and properties listed
- **Use For**: Database schema design, ORM model creation, data validation

---

### 10. State Machines

#### **15-state-diagram.puml**
- **Type**: State Diagram
- **Purpose**: Status lifecycle flows for various entities
- **Content**:
  - Tourism Event Status Flow
    - draft → pending_validation → published → ongoing → completed/cancelled
  - Conservation Activity Status Flow
    - Similar to events with volunteer tracking
  - Content Validation Status Flow
    - draft → pending_validation → published/rejected/changes_requested
  - Destination Status Flow
    - draft → published → featured → archived
  - Virtual Tour Status Flow
    - draft → published → archived
  - Notification Status Flow
    - unread → read → deleted
  - Environmental Report Status Flow
    - submitted → under_review → monitoring/concern/critical → resolved
- **Use For**: State management implementation, database trigger design, workflow validation

---

### 11. System Architecture

#### **16-deployment-diagram.puml**
- **Type**: Deployment/Component Diagram
- **Purpose**: Overall system architecture and component interactions
- **Content**:
  - Client Layer
    - Web browser with React/Vue frontend
    - Responsive UI components
    - Mobile app (future)
  - CDN & Static Assets
    - Image server
    - CSS/JS caching
    - 3D model storage
  - Application Server (Laravel)
    - Web routing layer
    - Controllers organized by role
    - Core services (Search, Filter, Notification, Validation)
  - Database Layer
    - MySQL/SQLite main database
    - Redis cache for sessions and query caching
  - File Storage
    - Local storage for uploads
    - Cloud storage (S3/Google Cloud) for backups
  - Email & Notification Service
    - SMTP server integration
    - Email template system
    - Notification queue
  - External Services
    - Google OAuth
    - Map APIs (Leaflet/Mapbox)
    - 3D rendering engines (A-Frame/Three.js)
  - Admin Tools
    - Laravel Artisan CLI
    - Database migrations
    - Seeders and backups
- **Use For**: Infrastructure planning, deployment strategy, technology stack documentation

---

### 12. Data Flow

#### **17-data-flow-diagram.puml**
- **Type**: Data Flow Diagram
- **Purpose**: How data moves through the system
- **Content**:
  - User authentication flows
  - Search and discovery flows
  - Destination viewing with image loading
  - Virtual tour experience with 3D model streaming
  - Event registration with participant tracking
  - Volunteer activity workflow
  - Content submission and validation
  - Report creation and notification
  - Data export processes
  - Cache utilization
  - Database interactions
  - File storage operations
- **Use For**: API design, database query optimization, cache strategy

---

### 13. User Journey

#### **18-user-journey.puml**
- **Type**: Activity Diagram
- **Purpose**: Complete end-to-end tourist user journey
- **Content**:
  - App discovery
  - Registration (or guest browsing)
  - Destination exploration
  - Educational content consumption
  - Virtual tour experience
  - Event discovery and registration
  - Volunteer activity participation
  - Dashboard usage
  - Profile management
  - Event attendance
  - Repeat engagement
- **Use For**: User experience design, feature prioritization, onboarding flow

---

## Quick Reference Matrix

| Diagram | Type | Focus | Audience |
|---------|------|-------|----------|
| 01 | Use Case | System Overview | Stakeholders, PMs |
| 02 | Use Case | Authentication | Security, Backend |
| 03 | Use Case | Admin Features | Developers, PM |
| 04 | Use Case | Tourist Features | Designers, Frontend |
| 05 | Use Case | Stakeholder Features | Backend, Business |
| 06 | Use Case | Shared Features | Full Team |
| 07 | Activity | Registration | Frontend, QA |
| 08 | Activity | Event Registration | Backend, QA |
| 09 | Activity | Content Validation | Backend, PM |
| 10 | Activity | Virtual Tour | Frontend, Design |
| 11 | Sequence | Login | Backend, Security |
| 12 | Sequence | Event Registration | Backend, QA |
| 13 | Sequence | Content Validation | Backend, QA |
| 14 | Class | Data Model | Backend, DBA |
| 15 | State | Status Flows | Backend, QA |
| 16 | Deployment | Architecture | DevOps, Tech Lead |
| 17 | Data Flow | System Data | Backend, Architect |
| 18 | Activity | User Journey | UX, Product |

---

## How to Use These Diagrams

### For Development
1. **Backend Developers**: Use diagrams 11-13 for implementation details
2. **Frontend Developers**: Use diagrams 04, 06, 07, 10, 18 for UI/UX guidance
3. **Full Stack**: Start with 01, 16, 17 for overall understanding

### For Planning
1. **Project Managers**: Present 01, 18 to stakeholders
2. **Architects**: Review 14, 15, 16, 17 for system design
3. **QA Teams**: Use 08, 09, 10, 12, 13, 15 for test case creation

### For Documentation
1. **Technical Documentation**: Include 14, 15, 16, 17
2. **User Documentation**: Include 01, 04, 18
3. **API Documentation**: Include 11, 12, 13, 17

### For Training
1. **New Team Members**: Start with 01, 16, 18
2. **Feature-Specific Training**: Use corresponding diagram (04 for tourist features, etc.)
3. **Workflow Training**: Use activity diagrams (07-10)

---

## Updating Diagrams

When adding new features:
1. Update relevant use case diagram (01-06)
2. Add activity diagram if new user flow
3. Update class diagram if new entities
4. Update state diagram if new status
5. Update sequence diagram if complex interaction
6. Update deployment diagram if new service
7. Update data flow diagram if new data flow
8. Update user journey if impacts tourist experience

---

## Version Control

- Keep PlantUML files in version control
- Update diagrams when architecture changes
- Reference commit messages when updating
- Document breaking changes in this README

---

## Tools & Resources

### PlantUML Documentation
- Official Site: https://plantuml.com
- Full Language Reference: https://plantuml.com/guide
- PlantUML Cheat Sheet: https://plantuml.com/shortcut

### VS Code Extensions
- PlantUML by jebbs
- PlantUML Previewer by tnatoli

### Online Editors
- PlantUML Online: https://www.plantuml.com/plantuml/uml/
- PlantText: https://www.planttext.com

### Export Formats
- PNG (default)
- SVG (vector, better for web)
- PDF (for documentation)
- EPS (for printing)

---

## Notes

- All diagrams follow consistent naming conventions
- Color scheme matches organization standards
- Diagrams are kept at appropriate abstraction levels
- Comments and notes explain complex sections
- Regular updates ensure diagrams stay synchronized with codebase

---

**Last Updated**: December 10, 2025
**Total Diagrams**: 18
**Format**: PlantUML v1.2024.12
