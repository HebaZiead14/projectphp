// Example: Confirm deletion
function confirmDelete(url) {
    if(confirm("هل أنت متأكد من حذف هذا المنتج؟")) {
        window.location.href = url;
    }
}