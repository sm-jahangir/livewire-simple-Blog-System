Single File

<x-backend.form.file-upload
    name="product_image"
    label="Upload Product Image"
    :multiple="false"
    accept="image/*"
/>


Multiple Files

<x-backend.form.file-upload
    name="product_images"
    label="Upload Product Images"
    :multiple="true"
    accept=".jpg,.png"
/>
