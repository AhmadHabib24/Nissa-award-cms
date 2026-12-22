function registerNissaAgentTools(contact) {
    const email = contact?.email || 'contact@nissaawards.com';
    const phone = contact?.phone || '+92 309 7961212';

    if (typeof navigator === 'undefined' || !navigator.modelContext?.registerTool) {
        return;
    }

    try {
        navigator.modelContext.registerTool({
            name: 'nissa_contact',
            description: 'Get official Nissa Awards contact email and phone for nominations, sponsorship, or voting support.',
            inputSchema: {
                type: 'object',
                properties: {},
                additionalProperties: false,
            },
            async execute() {
                return {
                    content: [
                        {
                            type: 'text',
                            text: `Nissa Awards contact — Email: ${email} | Phone: ${phone} | Vote: ${window.location.origin}/vote`,
                        },
                    ],
                };
            },
        });
    } catch (error) {
        console.debug('WebMCP tool registration skipped', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const meta = document.querySelector('meta[name="nissa-contact"]');
    let contact = null;

    if (meta?.content) {
        try {
            contact = JSON.parse(meta.content);
        } catch {
            contact = null;
        }
    }

    registerNissaAgentTools(contact);
});