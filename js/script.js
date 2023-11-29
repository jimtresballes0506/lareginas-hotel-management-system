function dropHandler(event) {
    event.preventDefault();
    var items = event.dataTransfer.items;
    var formData = new FormData();
    var hasFiles = false;

    for (var i = 0; i < items.length; i++) {
        var item = items[i];
        if (item.kind === 'file') {
            var file = item.getAsFile();
            if (file.size <= 35 * 1024 * 1024) { // Maximum file size: 35MB
                formData.append('files[]', file);
                hasFiles = true;
            } else {
                alert('File size exceeds the maximum limit of 35MB: ' + file.name);
            }
        }
    }

    if (hasFiles) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'upload.php', true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                alert('File uploaded successfully!');
                refreshFileList(); // Refresh the list of uploaded files
                location.reload();
            } else {
                alert('Error uploading file.');
            }
        };
        xhr.send(formData);
    } else {
        alert('No files found.');
    }
}

    function dragOverHandler(event) {
        event.preventDefault();
    }

    function refreshFileList() {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'get_files.php', true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                var fileList = document.getElementById('fileList');
                fileList.innerHTML = xhr.responseText;
                
            } else {
                console.log('Error fetching file list.');
            }
        };
        xhr.send();
        
    }


    // Refresh the file list when the page loads
    document.addEventListener('DOMContentLoaded', function () {
        refreshFileList();
        
    });



    function confirmDelete(fileId) {
        var confirmation = confirm("Are you sure you want to remove this file?");
        if (confirmation) {
            deleteFile(fileId);
            
        }
    }


    function deleteFile(fileId) {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_files.php?file_id=' + fileId, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
        var response = JSON.parse(xhr.responseText);
        if (response.success) {
            alert(response.message);
            refreshFileList(); // Refresh the list of uploaded files
            location.reload();
        } else {
            alert(response.message);
        }
        } else {
        alert('Error deleting file.');
        }
    };
    xhr.send();
    }



    function chooseFile() {
        document.getElementById('fileInput').click();
    }

    function handleChosenFile(event) {
        var files = event.target.files; // Get the selected files
        var formData = new FormData();
        var hasFiles = false;
    
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            if (file.size <= 35 * 1024 * 1024) { // Maximum file size: 35MB
                formData.append('files[]', file);
                hasFiles = true;
            } else {
                alert('File size exceeds the maximum limit of 35MB: ' + file.name);
            }
        }
    
        if (hasFiles) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'upload.php', true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    alert('File uploaded successfully!');
                    refreshFileList(); // Refresh the list of uploaded files
                    location.reload();
                } else {
                    alert('Error uploading file.');
                }
            };
            xhr.send(formData);
        } else {
            alert('No files selected.');
        }
    }