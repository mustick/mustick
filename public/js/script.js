
// 产品展示网站 JavaScript

// 图片预览功能
function previewImage(input, previewId) {
    if (input.files &amp;&amp; input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
            document.getElementById(previewId).style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// 确认删除
function confirmDelete(message) {
    return confirm(message || '确定要删除吗？');
}

