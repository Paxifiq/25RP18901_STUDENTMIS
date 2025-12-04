pipeline {
  agent any

  environment {
    DOCKER_COMPOSE = 'docker-compose.yml'
    IMAGE_NAME = '25rp18901_web'
  }

  stages {
    stage('Checkout') {
      steps {
        echo "stage running: Checkout"
        checkout scm
      }
    }

    stage('Build Docker Image') {
      steps {
        echo "stage running: Build Docker Image"
        sh '''
if command -v docker >/dev/null 2>&1; then
  docker build -t ${IMAGE_NAME} .
else
  echo "docker CLI not available on this agent  skipping docker build"
fi
'''
      }
    }

    stage('Compose Up') {
      steps {
        echo "stage running: Compose Up"
        sh '''
if command -v docker-compose >/dev/null 2>&1; then
  docker-compose -f ${DOCKER_COMPOSE} up -d --build
else
  echo "docker-compose not available on this agent  skipping compose up"
fi
'''
      }
    }

    stage('Smoke Test') {
      steps {
        echo "stage running: Smoke Test"
        sh 'echo "No automated tests configured. Add tests or functional checks here."'
      }
    }

    stage('Cleanup') {
      steps {
        echo "stage running: Cleanup"
        sh '''
if command -v docker-compose >/dev/null 2>&1; then
  docker-compose -f ${DOCKER_COMPOSE} down
else
  echo "docker-compose not available  nothing to stop"
fi
'''
      }
    }
  }

  post {
    always {
      echo 'Pipeline finished.'
    }
  }
}