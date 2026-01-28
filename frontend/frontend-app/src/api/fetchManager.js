export async function fetchManager(options) {
  const { request, onSuccess, onError } = options;

  try {
    const response = await request();
    onSuccess && onSuccess(response.data);
  } catch (err) {
    console.error(err);
    onError && onError(err);
  }
}
