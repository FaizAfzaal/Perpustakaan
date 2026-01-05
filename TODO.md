# Recycle Bin Feature Implementation

## Pending Tasks
- [x] Create migrations to add deleted_at columns to books, authors, categories, loans tables
- [x] Update Book, Author, Category models to use SoftDeletes trait
- [x] Update controllers to use soft deletes instead of hard deletes
- [x] Create RecycleBinController for managing soft deleted items
- [x] Add recycle bin routes protected by admin/staff middleware
- [x] Create recycle bin views for restoration and permanent deletion
- [ ] Update existing views to exclude soft deleted items
- [ ] Run migrations
- [ ] Test soft delete functionality
- [ ] Test recycle bin features
