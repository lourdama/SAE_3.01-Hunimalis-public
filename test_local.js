import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    stages: [
        { duration: '1m', target: 20 }, 
        { duration: '3m', target: 50 }, 
        { duration: '1m', target: 0 },  
    ],
    thresholds: {
        http_req_failed: ['rate<0.01'],   
        http_req_duration: ['p(95)<2500'], 
    },
};

export default function () {
    const url = 'http://localhost:1204'; 

    let res = http.get(`${url}/login`);
    let csrfToken = res.html().find('input[name="_token"]').attr('value');

    let loginRes = http.post(`${url}/login`, {
        _token: csrfToken,
        email: 'contact@hunimalis.com', 
        password: 'password',
    });

    check(loginRes, { 'Connexion Pro réussie': (r) => r.status === 200 });

    
    http.get(`${url}/dashboard`); 
    
    http.get(`${url}/animaux`); 
    
    http.get(`${url}/prestations`); 

    sleep(2);
}



