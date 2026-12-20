pipeline {
    agent any

    environment {
        IMAGE = 'jonathanrionaldo/kirimcepet'
        TAG = "${env.BUILD_NUMBER}"
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Test') {
            steps {
                bat 'docker build --target test -t %IMAGE%:test .'
                bat 'docker run --rm %IMAGE%:test'
            }
        }

        stage('Build Image') {
            steps {
                bat 'docker build -t %IMAGE%:%TAG% -t %IMAGE%:latest .'
            }
        }

        stage('Push Image') {
            when {
                branch 'main'
            }
            steps {
                withCredentials([usernamePassword(credentialsId: 'dockerhub-credentials',
                    usernameVariable: 'USER', passwordVariable: 'PASS')]) {
                    bat 'echo %PASS%| docker login -u %USER% --password-stdin'
                    bat 'docker push %IMAGE%:%TAG% && docker push %IMAGE%:latest'
                }
            }
        }

        stage('Deploy') {
            when {
                branch 'main'
            }
            steps {
                bat 'docker compose pull app && docker compose up -d'
            }
        }

        stage('Smoke Test') {
            when {
                branch 'main'
            }
            steps {
                bat 'ping -n 16 127.0.0.1 >nul && curl -fsS --retry 5 --retry-delay 3 --retry-connrefused http://localhost:8000/health'
            }
        }
    }

    post {
        success {
            echo 'Pipeline sukses: aplikasi ter-deploy'
        }
        failure {
            echo 'Pipeline gagal: cek stage yang merah'
        }
    }
}
