
terraform {
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 6.0"
    }
  }
}

provider "aws" {
  region = "ap-south-1"
}

resource "aws_instance" "my_ec2" {
  ami           = "ami-02f853b31ccb5871f"
  instance_type = "t3.micro"

  tags = {
    Name        = "Terraform-EC2"
    Environment = "Dev"
    ManagedBy   = "Terraform"
  }
}

output "instance_id" {
  value = aws_instance.my_ec2.id
}

output "public_ip" {
  value = aws_instance.my_ec2.public_ip
}
