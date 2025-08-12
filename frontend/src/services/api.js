const API_BASE_URL = 'http://localhost:8000/api';

class ApiService {
    async getUserAchievements(userId) {
        const response = await fetch(`${API_BASE_URL}/users/${userId}/achievements`);
        console.log("the response")
        console.log(response)
        if (!response.ok) {
            console.log(response);
            throw new Error('Failed to fetch user achievements');
        }
        return response.json();
    }

    async simulatePurchase(userId) {
        const response = await fetch(`${API_BASE_URL}/purchase`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
        });
        if (!response.ok) {
            throw new Error('Failed to simulate purchase');
        }
        return response.json();
    }
}

export default new ApiService();