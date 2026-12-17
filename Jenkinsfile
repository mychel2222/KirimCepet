pipeline {
    agent any

    environment {
        IMAGE_NAME = 'jonathanrionaldo/kirimcepet'
        REGISTRY_CREDENTIALS = 'dockerhub-credentials'
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Test') {
            steps {
                bat 'docker build --target test -t %IMAGE_NAME%:test-%BUILD_NUMBER% .'
                bat 'docker run --rm %IMAGE_NAME%:test-%BUILD_NUMBER%'
            }
        }

        stage('Build Image') {
            steps {
                bat 'docker build -t %IMAGE_NAME%:%BUILD_NUMBER% -t %IMAGE_NAME%:latest .'
            }
        }

        stage('Push Image') {
            when {
                branch 'main'
            }
            steps {
                withCredentials([usernamePassword(credentialsId: REGISTRY_CREDENTIALS,
                    usernameVariable: 'USER', passwordVariable: 'PASS')]) {
                    bat 'echo %PASS%| docker login -u %USER% --password-stdin'
                    bat 'docker push %IMAGE_NAME%:%BUILD_NUMBER%'
                    bat 'docker push %IMAGE_NAME%:latest'
                }
            }
        }

        stage('Deploy') {
            when {
                branch 'main'
            }
            steps {
                bat '''
                    if not exist .env (
                        if exist .env.example (
                            copy /Y .env.example .env
                        ) else (
                            (
                                echo APP_NAME=KirimCepat
                                echo APP_ENV=production
                                echo APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=
                                echo APP_DEBUG=false
                                echo DB_CONNECTION=pgsql
                                echo DB_HOST=database
                                echo DB_PORT=5432
                                echo DB_DATABASE=kirimcepat_db
                                echo DB_USERNAME=kirimcepat_user
                                echo DB_PASSWORD=
                            ) > .env
                        )
                    )
                    docker compose down -v
                    docker compose pull app && docker compose up -d
                '''
            }
        }

        stage('Smoke Test') {
            when {
                branch 'main'
            }
            steps {
                bat 'ping -n 16 127.0.0.1 >nul && curl -fsS http://localhost:8000/health'
            }
        }
    }

    post {
        success {
            echo 'Pipeline SUKSES: build, test, dan deployment KirimCepat berjalan baik.'
        }
        failure {
            echo 'Pipeline GAGAL: periksa stage yang merah pada console log.'
        }
        always {
            echo 'Selesai build 🏁OYYY'
        }
    }
}
