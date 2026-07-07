
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        ateliah: {
                            primary: '#6C4AB6',
                            secondary: '#3B2B63',
                        },
                        // Cores para status do Kanban
                        status: {
                            aberta: '#3B82F6', // blue-500
                            em_andamento: '#F59E0B', // amber-500
                            aguardando_aprovacao: '#F97316', // orange-500
                            pronta_retirada: '#10B981', // emerald-500
                            finalizada: '#6B7280', // gray-500
                            cancelada: '#EF4444', // red-500
                        }
                    }
                }
            }
        }
    