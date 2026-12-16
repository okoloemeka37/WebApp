


export default async function uploadMediaToCloudinary(file, cloudName, uploadPreset) {
  const name = file.name || '';
  const type = (file.type || '').toLowerCase();

  const isVideo =
    type.startsWith('video/') ||
    /\.(mp4|mov|avi|mkv|webm|3gp|m4v)$/i.test(name);

  const isImage =
    !isVideo &&
    (type.startsWith('image/') ||
      /\.(jpg|jpeg|png|webp|gif|bmp|heic|heif)$/i.test(name));

  const isRawDoc =
    !isVideo &&
    !isImage &&
    (type.startsWith('application/') ||
      type.startsWith('text/') ||
      /\.(pdf|doc|docx|xls|xlsx|ppt|pptx|csv|txt|json|xml|zip|rar|7z)$/i.test(name));

  const resourceType = isVideo ? 'video' : isImage ? 'image' : 'raw';
  const endpoint = `https://api.cloudinary.com/v1_1/dwr4ln9qs/${resourceType}/upload`;

  const formData = new FormData();
  formData.append('file', file);
  formData.append('upload_preset', 'wa_frontend_unsigned');
  formData.append('folder', `whatsapp/uploads/${resourceType}`);

  const response = await fetch(endpoint, {
    method: 'POST',
    body: formData,
  });

  const data = await response.json();

  if (!response.ok) {
    throw new Error(data.error?.message || 'Cloudinary upload failed');
  }

  return {
    url: data.secure_url,
    publicId: data.public_id,
    resourceType,
    bytes: data.bytes,
    format: data.format,
    fileName: file.name,
    mimetype: file.type,
  };
}

// Example usage with an <input type="file" id="imageInput">
document.getElementById('imageInput')?.addEventListener('change', async (event) => {
  const file = event.target.files?.[0];
  if (!file) return;

  try {
    const uploaded = await uploadImageToCloudinary(
      file,
      'your_cloud_name',
      'wa_frontend_unsigned'
    );
    console.log('Uploaded URL:', uploaded.url);
    // Next: send uploaded.url to your Laravel backend to forward to WhatsApp via Evolution API
  } catch (err) {
    console.error(err);
  }
});