import { useState, useCallback } from 'react';

export interface Notification {
    id: string;
    type: 'success' | 'error' | 'warning' | 'info';
    title: string;
    message: string;
    duration?: number;
}

export const useNotification = () => {
    const [notifications, setNotifications] = useState<Notification[]>([]);

    const addNotification = useCallback((notification: Omit<Notification, 'id'>) => {
        const id = Date.now().toString();
        const newNotification: Notification = {
            id,
            duration: 5000,
            ...notification
        };

        setNotifications(prev => [...prev, newNotification]);

        // Auto remove notification after duration
        if (newNotification.duration && newNotification.duration > 0) {
            setTimeout(() => {
                removeNotification(id);
            }, newNotification.duration);
        }

        return id;
    }, []);

    const removeNotification = useCallback((id: string) => {
        setNotifications(prev => prev.filter(notification => notification.id !== id));
    }, []);

    const clearAllNotifications = useCallback(() => {
        setNotifications([]);
    }, []);

    const showSuccess = useCallback((title: string, message: string) => {
        return addNotification({ type: 'success', title, message });
    }, [addNotification]);

    const showError = useCallback((title: string, message: string) => {
        return addNotification({ type: 'error', title, message });
    }, [addNotification]);

    const showWarning = useCallback((title: string, message: string) => {
        return addNotification({ type: 'warning', title, message });
    }, [addNotification]);

    const showInfo = useCallback((title: string, message: string) => {
        return addNotification({ type: 'info', title, message });
    }, [addNotification]);

    return {
        notifications,
        addNotification,
        removeNotification,
        clearAllNotifications,
        showSuccess,
        showError,
        showWarning,
        showInfo
    };
};
