function fileValidation() {
    let fileInput = document.getElementById('file_upload');
    const filePath = fileInput.value;

    // Allowing file type
    const allowedExtensions = /(\.zip)$/i;

    if (!allowedExtensions.test(filePath)) {
        alert(filePath);
        let btn = document.getElementById('upload_button');
        btn.setAttribute('disabled', '');
        alert(Joomla.JText._('COM_JSCHEDULE_SCHEDULES_UPLOAD_WRONG_FILE_TYPE'));
        fileInput.value = '';
    } else {
        let btn = document.getElementById('upload_button');
        btn.removeAttribute('disabled');
        btn.disabled=false;
    }
    return false;
}