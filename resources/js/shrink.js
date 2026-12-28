// Phone photos are often bigger than the 4 MB a request can carry on the host,
// so big images are made smaller in the browser before they are sent.
const LIMIT = 1.5 * 1024 * 1024; // smaller files go as they are
const SIDE = 2000; // longest side after shrinking

export async function shrinkImage(file) {
  if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type) || file.size <= LIMIT) return file;
  try {
    const img = await createImageBitmap(file);
    // JPEG stays JPEG; PNG/WebP become WebP so a clear background stays clear
    const type = file.type === 'image/jpeg' ? 'image/jpeg' : 'image/webp';
    let blob = null;
    // try smaller sizes until the photo fits
    for (const [side, quality] of [[SIDE, 0.85], [1600, 0.8], [1200, 0.75], [900, 0.7]]) {
      const scale = Math.min(1, side / Math.max(img.width, img.height));
      const canvas = document.createElement('canvas');
      canvas.width = Math.round(img.width * scale);
      canvas.height = Math.round(img.height * scale);
      canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
      blob = await new Promise((ok) => canvas.toBlob(ok, type, quality));
      if (blob && blob.size <= LIMIT) break;
    }
    img.close?.();
    if (!blob || blob.size >= file.size) return file;
    const name = file.name.replace(/\.\w+$/, '') + (type === 'image/jpeg' ? '.jpg' : '.webp');
    return new File([blob], name, { type, lastModified: Date.now() });
  } catch {
    return file;
  }
}

// normal forms: swap the chosen photo for the smaller one right away
document.addEventListener('change', async (e) => {
  const input = e.target;
  if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.files[0]) return;
  if (input.id === 'fRcpt') return; // checkout shrinks it while sending
  const small = await shrinkImage(input.files[0]);
  if (small === input.files[0]) return;
  const dt = new DataTransfer();
  dt.items.add(small);
  input.files = dt.files;
});
