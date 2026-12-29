document.querySelectorAll('form[data-confirm]').forEach(form=>{
    form.addEventListener('submit',event=>{
        if(!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
document.querySelectorAll('[data-preview]').forEach(input=>{
    input.addEventListener('change',()=>{
        const img=document.getElementById(input.dataset.preview);
        if(img.src.startsWith('blob:')) URL.revokeObjectURL(img.src);
        const file=input.files[0];
        const tooBig=file?.size>2*1024*1024;
        input.setCustomValidity(tooBig?'Ukuran foto maksimal 2 MB.':'');
        if(tooBig) input.reportValidity();
        img.hidden=!file || tooBig;
        if(!img.hidden) img.src=URL.createObjectURL(file);
    });
});
