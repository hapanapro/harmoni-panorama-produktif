(() => {
  const mc = document.modelContext || navigator.modelContext;
  if (!mc?.registerTool) return;
  try {
    mc.registerTool({
      name: "get_info_hapanapro",
      description: "Informasi kawasan dan kontak Harmoni Panorama Produktif",
      inputSchema: { type: "object", properties: {} },
      execute: async () => ({ content: [{ type: "text", text: "Kawasan yang memadukan panorama pegunungan dan kebun durian produktif di Tanjungsari, Kabupaten Bogor. Alamat: Sukarasa, Tanjungsari, Bogor. WhatsApp: +628211999881." }] })
    });
  } catch (e) { console.warn("WebMCP:", e); }
})();
